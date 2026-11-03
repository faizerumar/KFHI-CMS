<?php

namespace App\Services;

use App\Models\Child;
use App\Models\Guardian;
use DateTime;
use Illuminate\Support\Facades\DB;

class ChildCsvImporter
{
    public const MAX_ROWS = 10000;

    /** Normalised header (lowercase letters/digits only) => internal field. */
    private const ALIASES = [
        'child_code'            => ['childid', 'childcode', 'code'],
        'name'                  => ['nameofchild', 'childname', 'childnamewithoutinitials', 'fullname', 'fullnameenglish', 'name', 'studentname'],
        'first_name'            => ['firstname'],
        'middle_name'           => ['middlename'],
        'last_name'             => ['lastname', 'surname'],
        'date_of_birth'         => ['dateofbirth', 'dob', 'birthdate', 'birthday'],
        'gender'                => ['gender', 'sex'],
        'school_name'           => ['schoolname', 'school'],
        'grade'                 => ['grade', 'gradeclass', 'class'],
        'address'               => ['address', 'residentialaddress'],
        'district'              => ['district'],
        'gn_division'           => ['gndivision', 'gramaniladharigndivision', 'gramaniladhari', 'gn'],
        'notes'                 => ['notes', 'remarks'],
        'status'                => ['status'],
        'guardian_name'         => ['guardianname', 'primaryguardiansname', 'primaryguardian', 'parentname', 'guardian'],
        'father_name'           => ['fathersname', 'fathername'],
        'mother_name'           => ['mothersname', 'mothername'],
        'guardian_relationship' => ['guardianrelationship', 'relationship'],
        'phone'                 => ['contactnumber', 'guardiancontactnumber', 'phone', 'phonenumber', 'mobile', 'mobilenumber', 'contact', 'telephone'],
        'whatsapp'              => ['whatsappnumber', 'whatsapp'],
        'guardian_occupation'   => ['guardianoccupation', 'occupation'],
    ];

    public static function templateHeaders(): array
    {
        return [
            'Child ID', 'Child Name', 'Date of Birth', 'Gender', 'School Name', 'Grade', 'Address',
            'District', 'GN Division', 'Guardian Name', 'Guardian Relationship',
            'Guardian Contact Number', 'WhatsApp Number', 'Guardian Occupation', 'Notes',
        ];
    }

    public static function templateExample(): array
    {
        return [
            'LKA0050001', 'Nimal Perera', '2014-05-21', 'Male', 'Sample Maha Vidyalaya', 'Grade 6',
            '12 Temple Road', 'Badulla', 'Kandegedara', 'Sunil Perera', 'Father',
            '0771234567', '0771234567', 'Farmer', '',
        ];
    }

    /**
     * Read the CSV and decide what would happen to every row. Nothing is saved here.
     *
     * @param  array{update: bool, district: string}  $options
     */
    public function analyse(string $path, array $options): array
    {
        $table = $this->readTable($path);

        if (isset($table['error'])) {
            return ['error' => $table['error']];
        }

        [$headers, $records] = [$table['headers'], $table['records']];

        // Map columns to fields.
        $lookup = [];
        foreach (self::ALIASES as $field => $names) {
            foreach ($names as $name) {
                $lookup[$name] = $field;
            }
        }

        $columns = [];   // field => column index
        $ignored = [];
        $recognised = [];

        foreach ($headers as $index => $header) {
            $label = $this->clean($header);
            if ($label === '') {
                continue;
            }
            $field = $lookup[preg_replace('/[^a-z0-9]/', '', mb_strtolower($label))] ?? null;

            if ($field && ! isset($columns[$field])) {
                $columns[$field] = $index;
                $recognised[] = $label;
            } else {
                $ignored[] = $label;
            }
        }

        if (! isset($columns['child_code']) || (! isset($columns['name']) && ! isset($columns['first_name']))) {
            return ['error' => 'The file needs a "Child ID" column and a name column ("Name of Child", "Child Name" or "First Name"). Check the first row of your file.'];
        }

        $rows = [];
        $codeLines = [];
        $line = 1;

        foreach ($records as $record) {
            $line++;
            $get = fn (string $field) => isset($columns[$field]) ? $this->clean($record[$columns[$field]] ?? '') : '';

            $errors = [];
            $warnings = [];

            $code = mb_strtoupper($get('child_code'));
            if ($code === '') {
                $errors[] = 'Child ID is empty.';
            } elseif (mb_strlen($code) > 30) {
                $errors[] = 'Child ID is longer than 30 characters.';
            }

            $first = $get('first_name');
            $middle = $get('middle_name') ?: null;
            $last = $get('last_name') ?: null;

            if ($first === '') {
                $first = $get('name');
                $middle = null;
                $last = null;
            }

            if ($first === '') {
                $errors[] = 'Name is empty.';
            } elseif (mb_strlen($first) > 255) {
                $errors[] = 'Name is too long.';
            }

            $dob = $this->parseDate($get('date_of_birth'), $warnings);
            $gender = $this->parseGender($get('gender'), $warnings);

            $status = mb_strtolower($get('status'));
            if (! in_array($status, ['active', 'inactive'], true)) {
                $status = 'active';
            }

            $phone = $this->parsePhone($get('phone'), 'Contact number', $warnings);
            $whatsapp = $this->parsePhone($get('whatsapp'), 'WhatsApp number', $warnings);
            if ($whatsapp !== null && $whatsapp === $phone) {
                $whatsapp = null;
            }

            $guardianName = $get('guardian_name');
            $relationship = $get('guardian_relationship');

            if ($guardianName === '' && $get('mother_name') !== '') {
                $guardianName = $get('mother_name');
                $relationship = $relationship ?: 'Mother';
            } elseif ($guardianName === '' && $get('father_name') !== '') {
                $guardianName = $get('father_name');
                $relationship = $relationship ?: 'Father';
            }

            $occupation = $get('guardian_occupation');

            $guardian = null;
            if ($guardianName !== '' || $phone || $whatsapp || $occupation !== '') {
                $guardian = [
                    'full_name'       => mb_substr($guardianName !== '' ? $guardianName : 'Not provided', 0, 255),
                    'relationship'    => $relationship !== '' ? mb_substr($relationship, 0, 50) : null,
                    'phone'           => $phone,
                    'alternate_phone' => $whatsapp,
                    'occupation'      => $occupation !== '' ? mb_substr($occupation, 0, 255) : null,
                ];
            }

            $district = $get('district') ?: ($options['district'] ?? '');

            $rows[] = [
                'line'     => $line,
                'code'     => $code,
                'name'     => $first . ($last ? ' ' . $last : ''),
                'action'   => 'create',
                'child_id' => null,
                'errors'   => $errors,
                'warnings' => $warnings,
                'child'    => [
                    'child_code'    => $code,
                    'first_name'    => mb_substr($first, 0, 255),
                    'middle_name'   => $middle,
                    'last_name'     => $last,
                    'date_of_birth' => $dob,
                    'gender'        => $gender,
                    'school_name'   => $get('school_name') ?: null,
                    'grade'         => $get('grade') ? mb_substr($get('grade'), 0, 30) : null,
                    'address'       => $get('address') ?: null,
                    'district'      => $district !== '' ? mb_substr($district, 0, 100) : null,
                    'gn_division'   => $get('gn_division') ? mb_substr($get('gn_division'), 0, 150) : null,
                    'notes'         => $get('notes') ?: null,
                    'status'        => $status,
                ],
                'guardian' => $guardian,
            ];

            if ($code !== '') {
                $codeLines[$code][] = $line;
            }

            if ($line - 1 > self::MAX_ROWS) {
                return ['error' => 'The file has more than ' . number_format(self::MAX_ROWS) . ' rows. Please split it into smaller files.'];
            }
        }

        // IDs that appear more than once in the file are blocked, because they may be different children.
        foreach ($rows as &$row) {
            $lines = $codeLines[$row['code']] ?? [];
            if (count($lines) > 1) {
                $others = array_values(array_diff($lines, [$row['line']]));
                $row['errors'][] = 'Child ID is repeated in this file (also on line ' . implode(', ', $others) . ').';
            }
        }
        unset($row);

        // IDs that already exist in the database.
        $existing = [];
        foreach (array_chunk(array_keys($codeLines), 500) as $chunk) {
            foreach (Child::withTrashed()->whereIn('child_code', $chunk)->get(['id', 'child_code', 'deleted_at']) as $child) {
                $existing[mb_strtoupper($child->child_code)] = $child;
            }
        }

        $counts = ['total' => 0, 'create' => 0, 'update' => 0, 'skip' => 0, 'error' => 0, 'warnings' => 0];

        foreach ($rows as &$row) {
            $counts['total']++;
            $counts['warnings'] += count($row['warnings']);

            if ($row['errors']) {
                $row['action'] = 'error';
            } elseif (isset($existing[$row['code']])) {
                $child = $existing[$row['code']];

                if ($child->deleted_at) {
                    $row['action'] = 'error';
                    $row['errors'][] = 'This Child ID belongs to a deleted child record.';
                } elseif (! empty($options['update'])) {
                    $row['action'] = 'update';
                    $row['child_id'] = $child->id;
                } else {
                    $row['action'] = 'skip';
                }
            }

            $counts[$row['action']]++;
        }
        unset($row);

        return [
            'rows'       => $rows,
            'counts'     => $counts,
            'recognised' => $recognised,
            'ignored'    => $ignored,
        ];
    }

    /** Save the rows that passed the checks. */
    public function commit(array $rows, int $userId): array
    {
        $created = 0;
        $updated = 0;
        $guardians = 0;
        $now = now();

        DB::transaction(function () use ($rows, $userId, $now, &$created, &$updated, &$guardians) {
            $creates = array_values(array_filter($rows, fn ($r) => $r['action'] === 'create'));

            foreach (array_chunk($creates, 200) as $chunk) {
                Child::insert(array_map(fn ($r) => $r['child'] + [
                    'created_by' => $userId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $chunk));

                $ids = Child::whereIn('child_code', array_column($chunk, 'code'))->pluck('id', 'child_code');

                $guardianRows = [];
                foreach ($chunk as $r) {
                    if ($r['guardian'] && isset($ids[$r['code']])) {
                        $guardianRows[] = $r['guardian'] + [
                            'child_id'      => $ids[$r['code']],
                            'address'       => null,
                            'guardian_type' => null,
                            'is_primary'    => true,
                            'created_at'    => $now,
                            'updated_at'    => $now,
                        ];
                    }
                }

                if ($guardianRows) {
                    Guardian::insert($guardianRows);
                    $guardians += count($guardianRows);
                }

                $created += count($chunk);
            }

            // Existing children: fill in details only. Names and IDs are never changed.
            foreach ($rows as $r) {
                if ($r['action'] !== 'update') {
                    continue;
                }

                $fields = array_filter(
                    array_intersect_key($r['child'], array_flip(['date_of_birth', 'gender', 'school_name', 'grade', 'address', 'district', 'gn_division', 'notes'])),
                    fn ($v) => $v !== null && $v !== ''
                );

                if ($fields) {
                    Child::whereKey($r['child_id'])->update($fields + ['updated_at' => $now]);
                }

                if ($r['guardian']) {
                    $guardian = Guardian::where('child_id', $r['child_id'])->orderByDesc('is_primary')->orderBy('id')->first();
                    $guardianFields = array_filter($r['guardian'], fn ($v) => $v !== null && $v !== '');

                    if ($guardian) {
                        if (($guardianFields['full_name'] ?? null) === 'Not provided') {
                            unset($guardianFields['full_name']);
                        }
                        if ($guardianFields) {
                            $guardian->update($guardianFields);
                        }
                    } else {
                        Guardian::create($guardianFields + ['child_id' => $r['child_id'], 'is_primary' => true]);
                        $guardians++;
                    }
                }

                $updated++;
            }
        });

        return compact('created', 'updated', 'guardians');
    }

    /** Read the file as UTF-8 text and return the header row and data rows. */
    private function readTable(string $path): array
    {
        $content = @file_get_contents($path);

        if ($content === false || trim($content) === '') {
            return ['error' => 'The file is empty or could not be read.'];
        }

        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);

        if (! mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252');
        }

        $firstLine = strtok($content, "\n") ?: '';
        $delimiter = ',';
        $best = substr_count($firstLine, ',');
        foreach ([';', "\t"] as $candidate) {
            if (substr_count($firstLine, $candidate) > $best) {
                $delimiter = $candidate;
                $best = substr_count($firstLine, $candidate);
            }
        }

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $content);
        rewind($stream);

        $headers = fgetcsv($stream, 0, $delimiter, '"', '\\');
        if (! $headers) {
            fclose($stream);

            return ['error' => 'The file has no header row.'];
        }

        $records = [];
        while (($record = fgetcsv($stream, 0, $delimiter, '"', '\\')) !== false) {
            if (count(array_filter($record, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue; // skip fully empty lines
            }
            $records[] = $record;
        }
        fclose($stream);

        return ['headers' => $headers, 'records' => $records];
    }

    private function clean($value): string
    {
        return trim(preg_replace('/\s+/u', ' ', (string) $value));
    }

    private function parsePhone(string $raw, string $label, array &$warnings): ?string
    {
        $digits = preg_replace('/\D+/', '', $raw);

        if ($digits === '') {
            return null;
        }
        if (strlen($digits) === 11 && str_starts_with($digits, '94')) {
            return '0' . substr($digits, 2);
        }
        if (strlen($digits) === 9) {
            return '0' . $digits;
        }
        if (strlen($digits) === 10 && str_starts_with($digits, '0')) {
            return $digits;
        }

        $warnings[] = $label . ' "' . $raw . '" is not a valid number and was left blank.';

        return null;
    }

    private function parseDate(string $raw, array &$warnings): ?string
    {
        if ($raw === '') {
            return null;
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'd.m.Y', 'Y/m/d'] as $format) {
            $date = DateTime::createFromFormat('!' . $format, $raw);
            $errors = DateTime::getLastErrors();
            $clean = $date && (! $errors || ($errors['warning_count'] === 0 && $errors['error_count'] === 0));

            if ($clean) {
                if ($date > new DateTime('today') || (int) $date->format('Y') < 1950) {
                    $warnings[] = 'Date of birth "' . $raw . '" looks wrong and was left blank.';

                    return null;
                }

                return $date->format('Y-m-d');
            }
        }

        $warnings[] = 'Date of birth "' . $raw . '" was not understood and was left blank (use YYYY-MM-DD).';

        return null;
    }

    private function parseGender(string $raw, array &$warnings): ?string
    {
        if ($raw === '') {
            return null;
        }

        $value = mb_strtolower($raw);

        return match (true) {
            in_array($value, ['m', 'male', 'boy'], true)   => 'male',
            in_array($value, ['f', 'female', 'girl'], true) => 'female',
            $value === 'other'                             => 'other',
            default                                        => $this->unknownGender($raw, $warnings),
        };
    }

    private function unknownGender(string $raw, array &$warnings): ?string
    {
        $warnings[] = 'Gender "' . $raw . '" was not understood and was left blank.';

        return null;
    }
}
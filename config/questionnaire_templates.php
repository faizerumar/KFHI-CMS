<?php

/*
| Ready-made questionnaire templates.
| Each question: key (stable id), label, type, required, options, and optional 'settings'.
| settings.kind: photo (image upload), auto (calculated: age/bmi), repeater (add-more rows).
*/

return [
    'kfhi_child_information' => [
        'name' => 'KFHI Child Information Form',
        'title' => 'Child Information Form',
        'description' => 'Complete child profile: identity, family, education, health, sponsorship, support and protection details.',
        'sections' => [
            'Child Photograph' => [
                ['key' => 'photo', 'label' => 'Child Photograph (JPG, PNG or WebP, max 2 MB)', 'type' => 'text', 'settings' => ['kind' => 'photo']],
            ],
            'Basic Child Information' => [
                ['key' => 'child_code', 'label' => 'Child ID (e.g. LKA005123)', 'type' => 'text', 'required' => true],
                ['key' => 'child_name', 'label' => 'Child Name (Without Initials)', 'type' => 'text', 'required' => true],
                ['key' => 'full_name_en', 'label' => 'Full Name (English)', 'type' => 'text', 'required' => true],
                ['key' => 'dob', 'label' => 'Date of Birth', 'type' => 'date', 'required' => true],
                ['key' => 'age', 'label' => 'Age (calculated automatically)', 'type' => 'text', 'settings' => ['kind' => 'auto', 'auto' => 'age']],
                ['key' => 'gender', 'label' => 'Gender', 'type' => 'select', 'required' => true, 'options' => ['Male', 'Female', 'Other']],
                ['key' => 'registration_date', 'label' => 'Registration Date', 'type' => 'date'],
                ['key' => 'birth_cert_no', 'label' => 'Birth Certificate Number', 'type' => 'text'],
            ],
            'Address and Location' => [
                ['key' => 'address', 'label' => 'Residential Address', 'type' => 'textarea'],
                ['key' => 'district', 'label' => 'District', 'type' => 'text'],
                ['key' => 'gn_division', 'label' => 'Grama Niladhari (GN) Division', 'type' => 'text'],
                ['key' => 'location_map', 'label' => 'GPS Location Coordinates / Map Link', 'type' => 'text'],
            ],
            'Parent and Guardian Information' => [
                ['key' => 'father_name', 'label' => 'Father\'s Name', 'type' => 'text'],
                ['key' => 'mother_name', 'label' => 'Mother\'s Name', 'type' => 'text'],
                ['key' => 'guardian_name', 'label' => 'Primary Guardian\'s Name', 'type' => 'text'],
                ['key' => 'living_arrangement', 'label' => 'Child Living Arrangement', 'type' => 'select', 'options' => ['Both Parents', 'Father Only', 'Mother Only', 'Guardian', 'Other']],
                ['key' => 'guardian_contact', 'label' => 'Guardian Contact Number', 'type' => 'text'],
                ['key' => 'whatsapp_number', 'label' => 'WhatsApp Number', 'type' => 'text'],
                ['key' => 'emergency_contact_name', 'label' => 'Emergency Contact Name', 'type' => 'text'],
                ['key' => 'emergency_contact_relation', 'label' => 'Emergency Relationship', 'type' => 'text'],
                ['key' => 'emergency_contact_number', 'label' => 'Emergency Phone Number', 'type' => 'text'],
                ['key' => 'additional_guardians', 'label' => 'Additional Guardians (add as many as needed)', 'type' => 'text', 'settings' => ['kind' => 'repeater', 'add_label' => 'Add guardian', 'fields' => [['key' => 'name', 'label' => 'Guardian Name', 'type' => 'text'], ['key' => 'relation', 'label' => 'Relationship', 'type' => 'text'], ['key' => 'phone', 'label' => 'Contact Phone', 'type' => 'text']]]],
            ],
            'Family and Household Information' => [
                ['key' => 'family_members_count', 'label' => 'Number of Family Members', 'type' => 'number'],
                ['key' => 'children_count', 'label' => 'Number of Children in Family', 'type' => 'number'],
                ['key' => 'father_occupation', 'label' => 'Father\'s Occupation', 'type' => 'text'],
                ['key' => 'mother_occupation', 'label' => 'Mother\'s Occupation', 'type' => 'text'],
                ['key' => 'family_income_range', 'label' => 'Family Income Range (LKR)', 'type' => 'select', 'options' => ['Below LKR 25,000', 'LKR 25,000 - 45,000', 'LKR 45,000 - 70,000', 'Above LKR 70,000']],
                ['key' => 'housing_condition', 'label' => 'Housing Condition', 'type' => 'select', 'options' => ['Permanent (Concrete/Brick)', 'Semi-Permanent', 'Temporary / Mud / Clay', 'Rented / Shared']],
                ['key' => 'vulnerabilities', 'label' => 'Vulnerability Indicators (select all that apply)', 'type' => 'checkbox', 'options' => ['Single Parent', 'Chronic Illness', 'Disabled Parent', 'No Regular Income']],
            ],
            'Education and Personal Development' => [
                ['key' => 'school_name', 'label' => 'School Name', 'type' => 'text'],
                ['key' => 'grade', 'label' => 'Grade / Class', 'type' => 'text'],
                ['key' => 'education_progress', 'label' => 'Education Progress', 'type' => 'select', 'options' => ['Excellent', 'Good', 'Average', 'Needs Improvement']],
                ['key' => 'future_aspiration', 'label' => 'Dream / Future Aspiration', 'type' => 'text'],
                ['key' => 'favourite_hobby', 'label' => 'Favourite Activity / Hobby', 'type' => 'text'],
                ['key' => 'favourite_subject', 'label' => 'Favourite Subject', 'type' => 'text'],
                ['key' => 'learning_concerns', 'label' => 'Learning Concerns / Special Academic Needs', 'type' => 'textarea'],
            ],
            'Health and Disability Information' => [
                ['key' => 'height_cm', 'label' => 'Height (cm)', 'type' => 'number'],
                ['key' => 'weight_kg', 'label' => 'Weight (kg)', 'type' => 'number'],
                ['key' => 'bmi', 'label' => 'BMI (calculated automatically)', 'type' => 'text', 'settings' => ['kind' => 'auto', 'auto' => 'bmi']],
                ['key' => 'health_condition', 'label' => 'General Health Condition', 'type' => 'select', 'options' => ['Healthy / Good', 'Minor Medical Issues', 'Chronic Medical Condition', 'Under Special Care']],
                ['key' => 'disability_needs', 'label' => 'Disability / Special Needs', 'type' => 'text'],
                ['key' => 'health_support_required', 'label' => 'Health Support Required', 'type' => 'text'],
                ['key' => 'health_assessment_notes', 'label' => 'Health and Disability Assessment Notes', 'type' => 'textarea'],
            ],
            'Sponsorship Information' => [
                ['key' => 'sponsorship_start_date', 'label' => 'Sponsorship Start Date', 'type' => 'date'],
                ['key' => 'sponsorship_status', 'label' => 'Sponsorship Status', 'type' => 'select', 'options' => ['Active', 'Pending Match', 'On Hold', 'Graduated / Terminated']],
                ['key' => 'sponsor_reference', 'label' => 'Sponsor Reference Code', 'type' => 'text'],
                ['key' => 'sponsor_letters_count', 'label' => 'Number of Sponsor Letters Received', 'type' => 'number'],
                ['key' => 'sponsor_gifts_info', 'label' => 'Sponsor Gifts Received With Letter', 'type' => 'text'],
            ],
            'Financial and Savings Information' => [
                ['key' => 'family_financial_situation', 'label' => 'Family Financial Situation', 'type' => 'select', 'options' => ['Very Poor', 'Poor', 'Moderate', 'Self-Sufficient']],
                ['key' => 'livelihood_situation', 'label' => 'Livelihood Situation', 'type' => 'text'],
                ['key' => 'lss_bank_book_status', 'label' => 'LSS Bank Book Status', 'type' => 'select', 'options' => ['Opened & Active', 'Pending Opening', 'Not Opened']],
                ['key' => 'total_savings', 'label' => 'Total Savings (LKR)', 'type' => 'number'],
                ['key' => 'till_savings_info', 'label' => 'Till / Home Savings Box Details (Organization confirmation required)', 'type' => 'text'],
            ],
            'Child Needs and Material Assistance' => [
                ['key' => 'child_identified_needs', 'label' => 'Child\'s Identified Primary Needs', 'type' => 'text'],
                ['key' => 'bag_assistance', 'label' => 'Bag Assistance Provided', 'type' => 'select', 'options' => ['Yes', 'No', 'Pending']],
                ['key' => 'shoe_voucher', 'label' => 'Shoe Voucher Received', 'type' => 'select', 'options' => ['Yes', 'No']],
                ['key' => 'shoe_size', 'label' => 'Shoe Size', 'type' => 'text'],
                ['key' => 'raincoat_assistance', 'label' => 'Raincoat Assistance', 'type' => 'select', 'options' => ['Yes', 'No']],
                ['key' => 'tshirt_size', 'label' => 'T-shirt Size', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL']],
                ['key' => 'trouser_size', 'label' => 'Trouser / Skirt Size', 'type' => 'text'],
                ['key' => 'material_acknowledgement', 'label' => 'Child / Guardian Acknowledgement', 'type' => 'select', 'options' => ['Signed and Confirmed', 'Pending Signature']],
                ['key' => 'material_history', 'label' => 'Material Distribution History', 'type' => 'text', 'settings' => ['kind' => 'repeater', 'add_label' => 'Add item', 'fields' => [['key' => 'date', 'label' => 'Date', 'type' => 'date'], ['key' => 'item', 'label' => 'Item Name / Pack', 'type' => 'text'], ['key' => 'qty', 'label' => 'Quantity', 'type' => 'number']]]],
            ],
            'Child Protection and Follow-up Information' => [
                ['key' => 'last_home_visit_date', 'label' => 'Last Home Visit Date', 'type' => 'date'],
                ['key' => 'protection_ref', 'label' => 'Protection Concern Reference', 'type' => 'text'],
                ['key' => 'referral_organization', 'label' => 'Referral Organization (Aswesuma / Samurdhi)', 'type' => 'select', 'options' => ['None', 'Aswesuma Beneficiary', 'Samurdhi Beneficiary', 'Child Probation Dept', 'Other NGO']],
                ['key' => 'followup_action_date', 'label' => 'Follow-up Action Date', 'type' => 'date'],
                ['key' => 'completion_status', 'label' => 'Completion Status', 'type' => 'select', 'options' => ['Pending', 'In Progress', 'Completed']],
                ['key' => 'reviewed_by', 'label' => 'Reviewed By (Staff Name & Role)', 'type' => 'text'],
                ['key' => 'followup_requirements', 'label' => 'Follow-up Requirements & Description', 'type' => 'textarea'],
                ['key' => 'protection_remarks', 'label' => 'Remarks', 'type' => 'textarea'],
                ['key' => 'followup_log', 'label' => 'Follow-up Records Log', 'type' => 'text', 'settings' => ['kind' => 'repeater', 'add_label' => 'Add follow-up record', 'fields' => [['key' => 'date', 'label' => 'Date', 'type' => 'date'], ['key' => 'officer', 'label' => 'Officer Name', 'type' => 'text'], ['key' => 'notes', 'label' => 'Key Observations', 'type' => 'text']]]],
            ],
            'Programme Participation and Community Information' => [
                ['key' => 'capr_participation', 'label' => 'CAPR Participation (Child Advocacy & Protection Routine)', 'type' => 'select', 'options' => ['Active Participant', 'Occasional', 'Not Participating']],
                ['key' => 'ccc_status', 'label' => 'CCC Status (Child Care Committee)', 'type' => 'select', 'options' => ['Enrolled', 'Not Enrolled']],
                ['key' => 'vcdc_name', 'label' => 'Cornerstone VCDC Name', 'type' => 'text'],
                ['key' => 'vcdc_participation', 'label' => 'VCDC Attendance Rate', 'type' => 'select', 'options' => ['Regular (>80%)', 'Moderate (50-80%)', 'Low (<50%)']],
                ['key' => 'family_feedback', 'label' => 'Child / Family Feedback', 'type' => 'textarea'],
            ],
            'Supporting Documents' => [
                ['key' => 'bc_status', 'label' => 'Birth Certificate (BC) Status', 'type' => 'select', 'options' => ['Available & Verified', 'Available Unverified', 'Not Available']],
                ['key' => 'nic_status', 'label' => 'Parent / Guardian NIC Status', 'type' => 'select', 'options' => ['Available & Verified', 'Available Unverified', 'Not Available']],
                ['key' => 'documents', 'label' => 'Uploaded Documents (PDF, JPG or PNG, max 4 MB each)', 'type' => 'text', 'settings' => ['kind' => 'repeater', 'add_label' => 'Add document', 'fields' => [['key' => 'doc_type', 'label' => 'Document Type (BC / NIC / Medical)', 'type' => 'text'], ['key' => 'file', 'label' => 'File', 'type' => 'file'], ['key' => 'status', 'label' => 'Verification', 'type' => 'select', 'options' => ['Verified', 'Pending']]]]],
            ],
            'Disaster Risk Reduction (DRR)' => [
                ['key' => 'drr_risks', 'label' => 'Disaster Risks in the Area (select all that apply)', 'type' => 'checkbox', 'options' => ['Flood', 'Landslide', 'Drought', 'Cyclone/Wind']],
                ['key' => 'emergency_preparedness', 'label' => 'Emergency Preparedness Status', 'type' => 'select', 'options' => ['Family Trained in DRR', 'Basic Awareness Only', 'Needs DRR Orientation']],
                ['key' => 'drr_notes', 'label' => 'DRR Emergency Action Notes & Shelter Plan', 'type' => 'textarea'],
            ],
        ],
    ],
];
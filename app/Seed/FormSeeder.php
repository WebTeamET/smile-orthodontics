<?php

namespace App\Seed;

use App\Blocks\CommonContent;
use App\Branding\Branding;
use Closure;

/**
 * Creates the Contact Form 7 forms:
 *  - "Request An Appointment" for the header popup (partials/appointment-modal), selected in
 *    Appearance → Branding when no form is set. Fields match the old live site's "Consultation
 *    Request" modal (smileorthodontics.com). Stored in `smile_seed_forms` under `appointment`.
 *  - "Request A Consultation" for the Appointments page (full-bg-img-content `formId`, Figma
 *    2:22144). Same fields and mail, with Figma's labels and placeholders. Stored under
 *    `consultation`. Not in smileorthodontics.com.
 *  - "Doctor Referral Form" for New Patients - Doctor Referral Form (common-content `formId`, Figma
 *    2:26149): referring office sends the patient's details and x-rays. Stored under `referral`.
 *    Not in smileorthodontics.com.
 *  - "Contact Form" for Contact Us (full-bg-img-content `formId`, Figma 2:22389). Stored under
 *    `contact`. Not in smileorthodontics.com.
 *  - "Request An Appointment (Office Pages)" for the three office pages (Figma 2:23211), with a
 *    Preferred Office choice. Stored under `office_appointment`. Not in smileorthodontics.com.
 * Re-running never adds a second copy.
 *
 * The forms are written as plain posts plus the meta CF7 reads (_form, _mail, _messages…), so this
 * works when WP-CLI runs with --skip-plugins=contact-form-7 (CF7 needs a newer PHP than the local CLI).
 */
class FormSeeder
{
    public const OPTION = 'smile_seed_forms';

    private const TITLE = 'Request An Appointment';

    private const CONSULTATION_TITLE = 'Request A Consultation';

    private const REFERRAL_TITLE = 'Doctor Referral Form';

    private const CONTACT_TITLE = 'Contact Form';

    private const OFFICE_TITLE = 'Request An Appointment (Office Pages)';

    /**
     * Office pages "Request An Appointment" (Figma Barrington Office 2:23211): the consultation form
     * plus a required Preferred Office choice, on one row with New Patient. No asterisks, as in Figma.
     */
    public const OFFICE_FORM = <<<'FORM'
<div class="cf7-grid">
<fieldset class="cf7-field cf7-field--half cf7-choice"><legend class="cf7-label">New Patient*</legend>[radio new-patient use_label_element "Yes" "No"]</fieldset>
<label class="cf7-field cf7-field--half cf7-field--inline"><span class="cf7-label">Preferred Office*</span>[select* preferred-office first_as_label "Preferred Office" "Barrington Office" "Portsmouth Office" "Swansea Office"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Patient Name*</span>[text* patient-name autocomplete:name placeholder "Patient Name"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Parent/Guardian Name*</span>[text* guardian-name placeholder "Guardian Name"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Email*</span>[email* your-email autocomplete:email placeholder "Email"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Phone*</span>[tel* phone autocomplete:tel us-phone maxlength:20 placeholder "Phone"]</label>
<label class="cf7-field"><span class="cf7-label">How did you hear about our practice?</span>[text heard-about placeholder "How did you hear about our practice?"]</label>
<label class="cf7-field"><span class="cf7-label">Any additional information you would like us to know:</span>[textarea message placeholder "Any additional information you would like us to know:"]</label>
</div>
<div class="cf7-actions">[submit class:btn class:btn-primary "Request An Appointment"]</div>
FORM;

    /** Contact Us "Have Questions? Drop Us A Note!" (Figma 2:22389): labels with asterisks, as in Figma. */
    public const CONTACT_FORM = <<<'FORM'
<div class="cf7-grid">
<label class="cf7-field cf7-field--half"><span class="cf7-label">Name*</span>[text* your-name autocomplete:name placeholder "Name"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Email*</span>[email* your-email autocomplete:email placeholder "Email"]</label>
<label class="cf7-field"><span class="cf7-label">Message*</span>[textarea* message class:cf7-textarea--short placeholder "Message"]</label>
</div>
<div class="cf7-actions">[submit class:btn class:btn-primary "Submit"]</div>
FORM;

    /**
     * Doctor Referral Form page (Figma 2:26149). Labels and placeholders as in Figma, except the
     * Referring Doctor placeholder (Figma repeats "Email" there). Every required field has an asterisk
     * (client QA 2026-11-30; Figma has only the guardian one). Parent/Guardian's Name* is required, so
     * an empty one is highlighted like the others; Figma's "*If patient is a minor" note stays.
     * Required: patient name, date of birth, guardian, email, cell phone, referring doctor, initial
     * exam (CF7 checks them and tells screen readers). Date of birth: the last 100 years, not in the
     * future (client QA 2026-11-30, "odd dates like 11/11/1111 are allowed").
     * The x-ray upload is one file (CF7 has no multiple-file field), .docx or .pdf up to 10 MB as the
     * label says, sent as an email attachment. Its "Choose Files" button and "0 Files Uploaded" text
     * are the label and status of a visually hidden file input (resources/js/file-fields.js).
     */
    public const REFERRAL_FORM = <<<'FORM'
<div class="cf7-grid">
<label class="cf7-field cf7-field--half"><span class="cf7-label">Patient Name*</span>[text* patient-name placeholder "Patient Name"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Date Of Birth*</span>[date* dob min:today-100_years max:today placeholder "Date Of Birth"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Parent/Guardian's Name*</span>[text* guardian-name placeholder "Parent/Guardian's Name"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Email*</span>[email* your-email placeholder "Email"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Cell Phone*</span>[tel* cell-phone us-phone maxlength:20 placeholder "Cell Phone"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Referring Doctor*</span>[text* referring-doctor placeholder "Referring Doctor"]</label>
<label class="cf7-field"><span class="cf7-label">Notes</span>[textarea notes class:cf7-textarea--short placeholder "Notes"]</label>
<p class="cf7-note">*If patient is a minor</p>
<fieldset class="cf7-field cf7-choice cf7-choice--small"><legend class="cf7-label">Complimentary Initial Exam (Falamos Portugues)*</legend>[radio initial-exam use_label_element "Please contact patient to schedule an appointment" "Patient will contact your office"]</fieldset>
<fieldset class="cf7-field cf7-upload"><legend class="cf7-label">Upload x-rays | File Types: .docx and .pdf | Limit: 10mb</legend><div class="cf7-upload__box"><label class="btn btn-primary cf7-upload__button" for="referral-x-rays">Choose Files</label><span class="cf7-upload__status" aria-live="polite">0 Files Uploaded</span>[file x-rays id:referral-x-rays filetypes:docx|pdf limit:10mb]</div></fieldset>
</div>
<div class="cf7-actions">[submit class:btn class:btn-primary "Submit Form"]</div>
FORM;

    /**
     * Appointments page form (Contact → Contact Forms → Request A Consultation → Form). Field names
     * as in FORM, so both send the same email. Figma: one-line "New Patient" with nothing chosen,
     * placeholders repeating the labels, no divider and no asterisks (CF7 still marks the required
     * fields for screen readers and checks them on submit).
     */
    public const CONSULTATION_FORM = <<<'FORM'
<div class="cf7-grid">
<fieldset class="cf7-field cf7-choice"><legend class="cf7-label">New Patient*</legend>[radio new-patient use_label_element "Yes" "No"]</fieldset>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Patient Name*</span>[text* patient-name autocomplete:name placeholder "Patient Name"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Parent/Guardian Name (If Applicable)</span>[text guardian-name placeholder "Guardian Name"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Email*</span>[email* your-email autocomplete:email placeholder "Email"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Phone*</span>[tel* phone autocomplete:tel us-phone maxlength:20 placeholder "Phone"]</label>
<label class="cf7-field"><span class="cf7-label">How did you hear about our practice?</span>[text heard-about placeholder "How did you hear about our practice?"]</label>
<label class="cf7-field"><span class="cf7-label">Any additional information you would like us to know:</span>[textarea message placeholder "Any additional information you would like us to know:"]</label>
</div>
<div class="cf7-actions">[submit class:btn class:btn-primary "Request An Appointment"]</div>
FORM;

    /**
     * CF7 form template (Contact → Contact Forms → Request An Appointment → Form). Fields as on the old live site.
     * `us-phone` on the phone field turns on the US number check in app/filters.php.
     */
    public const FORM = <<<'FORM'
<div class="cf7-grid">
<fieldset class="cf7-field cf7-choice"><legend class="cf7-label">New Patient?</legend>[radio new-patient use_label_element default:1 "Yes" "No"]</fieldset>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Patient Name*</span>[text* patient-name autocomplete:name placeholder "e.g. John Doe"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Parent/Guardian Name (If Applicable)</span>[text guardian-name placeholder "e.g. Jane Doe"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Email*</span>[email* your-email autocomplete:email placeholder "e.g. johndoe@email.com"]</label>
<label class="cf7-field cf7-field--half"><span class="cf7-label">Phone*</span>[tel* phone autocomplete:tel us-phone maxlength:20 placeholder "e.g. 401-555-0123"]</label>
<div class="cf7-divider" aria-hidden="true"></div>
<label class="cf7-field"><span class="cf7-label">How did you hear about our practice?</span>[text heard-about placeholder "e.g. a friend, Google, my dentist"]</label>
<label class="cf7-field"><span class="cf7-label">Any additional information you would like us to know</span>[textarea message placeholder "Your message"]</label>
</div>
<div class="cf7-actions">[submit class:btn class:btn-primary "Request An Appointment"]</div>
FORM;

    public function __construct(private Closure $log) {}

    public function run(): void
    {
        $forms = (array) get_option(self::OPTION, []);
        $id = (int) ($forms['appointment'] ?? 0);

        if (! $id || get_post_type($id) !== CommonContent::FORM_POST_TYPE) {
            $id = $this->createForm(self::TITLE, self::FORM, 'appointment request');
            $forms['appointment'] = $id;
            update_option(self::OPTION, $forms);
            ($this->log)('Created the “'.self::TITLE."” contact form (#{$id}).");
        }

        $this->seedBranding($id);

        $consultation = (int) ($forms['consultation'] ?? 0);
        if (! $consultation || get_post_type($consultation) !== CommonContent::FORM_POST_TYPE) {
            $consultation = $this->createForm(self::CONSULTATION_TITLE, self::CONSULTATION_FORM, 'consultation request');
            $forms['consultation'] = $consultation;
            update_option(self::OPTION, $forms);
            ($this->log)('Created the “'.self::CONSULTATION_TITLE."” contact form (#{$consultation}).");
        }

        $referral = (int) ($forms['referral'] ?? 0);
        if (! $referral || get_post_type($referral) !== CommonContent::FORM_POST_TYPE) {
            $referral = $this->createForm(self::REFERRAL_TITLE, self::REFERRAL_FORM, 'doctor referral', [
                'Patient Name: [patient-name]',
                'Date Of Birth: [dob]',
                "Parent/Guardian's Name: [guardian-name]",
                'Email: [your-email]',
                'Cell Phone: [cell-phone]',
                'Referring Doctor: [referring-doctor]',
                'Complimentary Initial Exam: [initial-exam]',
                'Notes:',
                '[notes]',
                // No Reply-To: the email may be the patient's, not the referring doctor's.
            ], '[x-rays]', '');
            $forms['referral'] = $referral;
            update_option(self::OPTION, $forms);
            ($this->log)('Created the “'.self::REFERRAL_TITLE."” contact form (#{$referral}).");
        }

        $contact = (int) ($forms['contact'] ?? 0);
        if (! $contact || get_post_type($contact) !== CommonContent::FORM_POST_TYPE) {
            $contact = $this->createForm(self::CONTACT_TITLE, self::CONTACT_FORM, 'contact message', [
                'Name: [your-name]',
                'Email: [your-email]',
                'Message:',
                '[message]',
            ], nameTag: '[your-name]');
            $forms['contact'] = $contact;
            update_option(self::OPTION, $forms);
            ($this->log)('Created the “'.self::CONTACT_TITLE."” contact form (#{$contact}).");
        }

        $office = (int) ($forms['office_appointment'] ?? 0);
        if (! $office || get_post_type($office) !== CommonContent::FORM_POST_TYPE) {
            $office = $this->createForm(self::OFFICE_TITLE, self::OFFICE_FORM, 'appointment request', [
                'Preferred Office: [preferred-office]',
                'New Patient: [new-patient]',
                'Patient Name: [patient-name]',
                'Parent/Guardian Name: [guardian-name]',
                'Email: [your-email]',
                'Phone: [phone]',
                'Heard About Us: [heard-about]',
                'Additional Information:',
                '[message]',
            ]);
            $forms['office_appointment'] = $office;
            update_option(self::OPTION, $forms);
            ($this->log)('Created the “'.self::OFFICE_TITLE."” contact form (#{$office}).");
        }
    }

    /**
     * @param  string  $kind  for the email subject, e.g. "appointment request"
     * @param  string[]|null  $fields  email body lines; null = the appointment fields
     * @param  string  $attachments  CF7 file tags to attach, e.g. "[x-rays]"
     * @param  string  $headers  additional mail headers ('' = none)
     * @param  string  $nameTag  form tag for the sender's name in the subject
     */
    private function createForm(string $title, string $form, string $kind, ?array $fields = null, string $attachments = '', string $headers = 'Reply-To: [your-email]', string $nameTag = '[patient-name]'): int
    {
        // Sender must be on the site's own domain or many mail servers reject it (CF7 warns about this too).
        $host = wp_parse_url(home_url(), PHP_URL_HOST) ?: 'localhost';

        $mail = [
            'subject' => "[_site_title] {$kind}: {$nameTag}",
            'sender' => "[_site_title] <wordpress@{$host}>",
            'body' => implode("\n", [
                ...($fields ?? [
                    'New Patient: [new-patient]',
                    'Patient Name: [patient-name]',
                    'Parent/Guardian Name: [guardian-name]',
                    'Email: [your-email]',
                    'Phone: [phone]',
                    'Heard About Us: [heard-about]',
                    'Additional Information:',
                    '[message]',
                ]),
                '',
                '-- ',
                'Sent from [_url]',
            ]),
            // Placeholder recipient: set the practice's address in Contact → (this form) → Mail.
            'recipient' => '[_site_admin_email]',
            'additional_headers' => $headers,
            'attachments' => $attachments,
            'use_html' => 0,
            'exclude_blank' => 0,
        ];

        $id = wp_insert_post([
            'post_type' => CommonContent::FORM_POST_TYPE,
            'post_status' => 'publish',
            'post_title' => $title,
            'post_content' => $form,
        ], true);

        if (is_wp_error($id)) {
            ($this->log)("Could not create the “{$title}” form: ".$id->get_error_message());

            return 0;
        }

        $meta = [
            '_form' => $form,
            '_mail' => $mail,
            '_mail_2' => ['active' => false] + $mail, // auto-reply off, same as CF7's default
            '_messages' => $this->messages(),
            '_additional_settings' => '',
            '_locale' => get_locale(),
            // Same recipe as wpcf7_generate_contact_form_hash(); CF7 uses it in [contact-form-7 id="…"].
            '_hash' => hash('sha256', implode('|', [get_current_user_id(), $id, time(), home_url()])),
        ];
        foreach ($meta as $key => $value) {
            update_post_meta($id, $key, wp_slash($value));
        }

        return (int) $id;
    }

    /** CF7's default messages (it has no fallback when one is missing), with a friendlier "sent" text. */
    private function messages(): array
    {
        return [
            'mail_sent_ok' => 'Thank you for your request. A member of our team will contact you as soon as possible.',
            'mail_sent_ng' => 'There was an error trying to send your message. Please try again later.',
            'validation_error' => 'One or more fields have an error. Please check and try again.',
            'spam' => 'There was an error trying to send your message. Please try again later.',
            'accept_terms' => 'You must accept the terms and conditions before sending your message.',
            'invalid_required' => 'Please fill out this field.',
            'invalid_too_long' => 'This field has a too long input.',
            'invalid_too_short' => 'This field has a too short input.',
            'upload_failed' => 'There was an unknown error uploading the file.',
            'upload_file_type_invalid' => 'You are not allowed to upload files of this type.',
            'upload_file_too_large' => 'The uploaded file is too large.',
            'upload_failed_php_error' => 'There was an error uploading the file.',
            // Date fields have min / max limits (client QA 2026-11-30: "11/11/1111" was accepted).
            'invalid_date' => 'Please enter a valid date.',
            'date_too_early' => 'Please enter a valid date.',
            'date_too_late' => 'Please enter a valid date.',
            'invalid_number' => 'Please enter a number.',
            'number_too_small' => 'This field has a too small number.',
            'number_too_large' => 'This field has a too large number.',
            'quiz_answer_not_correct' => 'The answer to the quiz is incorrect.',
            'captcha_not_match' => 'Your entered code is incorrect.',
            'invalid_email' => 'Please enter an email address.',
            'invalid_url' => 'Please enter a URL.',
            // Shown by CF7's check while typing and by the US-number check (app/filters.php) on submit.
            'invalid_tel' => 'Please enter a valid phone number.',
        ];
    }

    /** Select the form in Branding only when none is chosen; never replace the client's choice. */
    private function seedBranding(int $id): void
    {
        $data = array_merge(Branding::defaults(), (array) get_option(Branding::OPTION, []));
        if (! $id || ! empty($data['appointment_form_id'])) {
            return;
        }

        $data['appointment_form_id'] = $id;

        // Stored directly, as in MediaSeeder: the admin sanitize callback expects form input.
        remove_all_filters('sanitize_option_'.Branding::OPTION);
        update_option(Branding::OPTION, $data);
        Branding::flush();
        ($this->log)('Appointment popup form selected in Branding.');
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeacherCommunicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['admin', 'guru']);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $action = $this->route()->getActionMethod();
        
        switch ($action) {
            case 'sendMessage':
                return $this->sendMessageRules();
            case 'sendBulkMessage':
                return $this->bulkMessageRules();
            case 'analyzeCommunication':
                return $this->analyzeRules();
            default:
                return [];
        }
    }

    /**
     * Rules for sending single message
     */
    protected function sendMessageRules(): array
    {
        return [
            'recipient_type' => 'required|in:siswa,wali_murid,guru,kelas',
            'recipient_id' => 'required|integer',
            'subject' => 'sometimes|nullable|string|max:255',
            'message' => 'required|string|min:10|max:5000',
            'priority' => 'sometimes|in:low,normal,high,urgent',
            'scheduled_at' => 'sometimes|nullable|date|after:now',
            'requires_response' => 'sometimes|boolean',
            'attachments' => 'sometimes|array|max:5',
            'attachments.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'template_id' => 'sometimes|nullable|integer',
            'auto_translate' => 'sometimes|boolean'
        ];
    }

    /**
     * Rules for bulk messaging
     */
    protected function bulkMessageRules(): array
    {
        return [
            'recipients' => 'required|array|min:1|max:100',
            'recipients.*.type' => 'required|in:siswa,wali_murid,guru',
            'recipients.*.id' => 'required|integer',
            'recipients.*.subject' => 'sometimes|nullable|string|max:255',
            'template' => 'required|string|min:10|max:5000',
            'personalizations' => 'sometimes|array',
            'personalizations.*' => 'string|max:255',
            'priority' => 'sometimes|in:low,normal,high,urgent',
            'scheduled_at' => 'sometimes|nullable|date|after:now',
            'batch_size' => 'sometimes|integer|min:1|max:50',
            'delay_between_batches' => 'sometimes|integer|min:0|max:3600'
        ];
    }

    /**
     * Rules for communication analysis
     */
    protected function analyzeRules(): array
    {
        return [
            'date_range' => 'sometimes|array',
            'date_range.start' => 'required_with:date_range|date',
            'date_range.end' => 'required_with:date_range|date|after:date_range.start',
            'analysis_type' => 'sometimes|in:patterns,sentiment,engagement,effectiveness',
            'recipient_filter' => 'sometimes|array',
            'subject_filter' => 'sometimes|array',
            'include_nlp' => 'sometimes|boolean',
            'export_format' => 'sometimes|in:pdf,excel,csv'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'recipient_type.required' => 'Tipe penerima wajib dipilih',
            'recipient_type.in' => 'Tipe penerima tidak valid',
            'recipient_id.required' => 'ID penerima wajib diisi',
            'recipient_id.integer' => 'ID penerima harus berupa angka',
            'message.required' => 'Pesan wajib diisi',
            'message.min' => 'Pesan minimal 10 karakter',
            'message.max' => 'Pesan maksimal 5000 karakter',
            'subject.max' => 'Subjek maksimal 255 karakter',
            'scheduled_at.after' => 'Waktu kirim harus di masa depan',
            'attachments.max' => 'Maksimal 5 file lampiran',
            'attachments.*.mimes' => 'File harus berformat pdf, doc, docx, jpg, jpeg, atau png',
            'attachments.*.max' => 'File maksimal 10MB',
            'recipients.required' => 'Daftar penerima wajib diisi',
            'recipients.min' => 'Minimal 1 penerima',
            'recipients.max' => 'Maksimal 100 penerima',
            'template.required' => 'Template pesan wajib diisi',
            'template.min' => 'Template minimal 10 karakter',
            'batch_size.min' => 'Ukuran batch minimal 1',
            'batch_size.max' => 'Ukuran batch maksimal 50',
            'delay_between_batches.max' => 'Delay maksimal 1 jam (3600 detik)',
            'date_range.start.required_with' => 'Tanggal mulai wajib diisi jika menggunakan rentang tanggal',
            'date_range.end.after' => 'Tanggal selesai harus setelah tanggal mulai'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set default values
        $this->merge([
            'priority' => $this->priority ?? 'normal',
            'requires_response' => $this->boolean('requires_response', false),
            'auto_translate' => $this->boolean('auto_translate', false),
            'include_nlp' => $this->boolean('include_nlp', true),
            'batch_size' => $this->batch_size ?? 10,
            'delay_between_batches' => $this->delay_between_batches ?? 5
        ]);

        // Clean message content
        if ($this->has('message')) {
            $this->merge([
                'message' => trim(strip_tags($this->message, '<p><br><strong><em><ul><ol><li>'))
            ]);
        }

        if ($this->has('template')) {
            $this->merge([
                'template' => trim(strip_tags($this->template, '<p><br><strong><em><ul><ol><li>'))
            ]);
        }
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Validate recipient exists
            if ($this->has(['recipient_type', 'recipient_id'])) {
                $this->validateRecipientExists($validator);
            }

            // Validate bulk recipients
            if ($this->has('recipients')) {
                $this->validateBulkRecipients($validator);
            }

            // Validate template variables
            if ($this->has(['template', 'personalizations'])) {
                $this->validateTemplateVariables($validator);
            }
        });
    }

    /**
     * Validate that recipient exists
     */
    protected function validateRecipientExists($validator): void
    {
        $type = $this->recipient_type;
        $id = $this->recipient_id;
        
        $modelMap = [
            'siswa' => \App\Models\Siswa::class,
            'guru' => \App\Models\Guru::class,
            'wali_murid' => \App\Models\WaliMurid::class,
            'kelas' => \App\Models\Kelas::class
        ];

        if (isset($modelMap[$type])) {
            $model = $modelMap[$type];
            $exists = $model::where('id', $id)
                ->where('lembaga_id', auth()->user()->lembaga_id)
                ->exists();

            if (!$exists) {
                $validator->errors()->add('recipient_id', 
                    ucfirst($type) . ' dengan ID tersebut tidak ditemukan');
            }
        }
    }

    /**
     * Validate bulk recipients
     */
    protected function validateBulkRecipients($validator): void
    {
        $recipients = $this->recipients ?? [];
        $duplicates = [];
        $seen = [];

        foreach ($recipients as $index => $recipient) {
            $key = $recipient['type'] . '_' . $recipient['id'];
            
            if (in_array($key, $seen)) {
                $duplicates[] = $index;
            } else {
                $seen[] = $key;
            }
        }

        if (!empty($duplicates)) {
            $validator->errors()->add('recipients', 
                'Terdapat penerima duplikat pada indeks: ' . implode(', ', $duplicates));
        }
    }

    /**
     * Validate template variables
     */
    protected function validateTemplateVariables($validator): void
    {
        $template = $this->template ?? '';
        $personalizations = $this->personalizations ?? [];
        
        // Extract variables from template {variable_name}
        preg_match_all('/\{([^}]+)\}/', $template, $matches);
        $templateVars = $matches[1] ?? [];
        
        $missingVars = array_diff($templateVars, array_keys($personalizations));
        
        if (!empty($missingVars)) {
            $validator->errors()->add('personalizations', 
                'Variable template berikut belum disediakan: ' . implode(', ', $missingVars));
        }
    }
}

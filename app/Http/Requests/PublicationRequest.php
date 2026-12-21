<?php

namespace App\Http\Requests;

use App\Models\Publication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PublicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canManageNews() ?? false;
    }

    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(['sar', 'publishing'])],
            'title_bs' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_bs' => ['nullable', 'string', 'max:5000'],
            'description_en' => ['nullable', 'string', 'max:5000'],
            'author_bs' => ['nullable', 'string', 'max:255'],
            'author_en' => ['nullable', 'string', 'max:255'],
            'publication_year' => ['nullable', 'integer', 'min:1800', 'max:'.(now()->year + 2)],
            'volume' => ['nullable', 'string', 'max:50'],
            'issue' => ['nullable', 'string', 'max:50'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_cover_image' => ['nullable', 'boolean'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
            'remove_pdf' => ['nullable', 'boolean'],
            'external_url' => ['nullable', 'url:http,https', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($this->input('status') !== 'published') {
                return;
            }

            /** @var Publication|null $publication */
            $publication = $this->route('publication');
            $keepsExistingPdf = $publication?->pdf_path && ! $this->boolean('remove_pdf');

            if (! $this->hasFile('pdf') && ! $keepsExistingPdf && blank($this->input('external_url'))) {
                $validator->errors()->add('pdf', __('publication_items.admin.document_required'));
            }
        }];
    }

    public function attributes(): array
    {
        return __('publication_items.admin.validation_attributes');
    }
}

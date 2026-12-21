@php($publication = $publication ?? null)

<div class="editor-grid">
    <div class="editor-main">
        <section class="admin-panel editor-panel">
            <h2>{{ __('publication_items.admin.basic_data') }}</h2>
            <div class="form-field">
                <label for="category">{{ __('publication_items.admin.category') }}</label>
                <select id="category" name="category" required>
                    <option value="sar" @selected(old('category', $publication?->category ?? request('category')) === 'sar')>{{ __('publication_items.admin.categories.sar') }}</option>
                    <option value="publishing" @selected(old('category', $publication?->category ?? request('category')) === 'publishing')>{{ __('publication_items.admin.categories.publishing') }}</option>
                </select>
            </div>
            <div class="form-field">
                <label for="publication_year">{{ __('publication_items.admin.publication_year') }}</label>
                <input id="publication_year" type="number" name="publication_year" min="1800" max="{{ now()->year + 2 }}" value="{{ old('publication_year', $publication?->publication_year) }}">
            </div>
            <div class="form-field">
                <label for="volume">{{ __('publication_items.admin.volume') }}</label>
                <input id="volume" name="volume" value="{{ old('volume', $publication?->volume) }}" maxlength="50">
            </div>
            <div class="form-field">
                <label for="issue">{{ __('publication_items.admin.issue') }}</label>
                <input id="issue" name="issue" value="{{ old('issue', $publication?->issue) }}" maxlength="50">
            </div>
        </section>

        <section class="admin-panel editor-panel">
            <div class="editor-panel-heading">
                <span>BS</span>
                <div><h2>{{ __('publication_items.admin.bs_content') }}</h2><p>{{ __('publication_items.admin.bs_intro') }}</p></div>
            </div>
            <div class="form-field">
                <label for="title_bs">{{ __('publication_items.admin.title_bs') }}</label>
                <input id="title_bs" name="title_bs" value="{{ old('title_bs', $publication?->title_bs) }}" maxlength="255" required>
            </div>
            <div class="form-field">
                <label for="author_bs">{{ __('publication_items.admin.author_bs') }}</label>
                <input id="author_bs" name="author_bs" value="{{ old('author_bs', $publication?->author_bs) }}" maxlength="255">
            </div>
            <div class="form-field">
                <label for="description_bs">{{ __('publication_items.admin.description_bs') }}</label>
                <textarea id="description_bs" name="description_bs" rows="8" maxlength="5000">{{ old('description_bs', $publication?->description_bs) }}</textarea>
            </div>
        </section>

        <section class="admin-panel editor-panel">
            <div class="editor-panel-heading">
                <span>EN</span>
                <div><h2>{{ __('publication_items.admin.en_content') }}</h2><p>{{ __('publication_items.admin.en_intro') }}</p></div>
            </div>
            <div class="form-field">
                <label for="title_en">{{ __('publication_items.admin.title_en') }}</label>
                <input id="title_en" name="title_en" value="{{ old('title_en', $publication?->title_en) }}" maxlength="255">
            </div>
            <div class="form-field">
                <label for="author_en">{{ __('publication_items.admin.author_en') }}</label>
                <input id="author_en" name="author_en" value="{{ old('author_en', $publication?->author_en) }}" maxlength="255">
            </div>
            <div class="form-field">
                <label for="description_en">{{ __('publication_items.admin.description_en') }}</label>
                <textarea id="description_en" name="description_en" rows="8" maxlength="5000">{{ old('description_en', $publication?->description_en) }}</textarea>
            </div>
        </section>
    </div>

    <aside class="editor-sidebar">
        <section class="admin-panel editor-panel editor-panel-sticky">
            <h2>{{ __('publication_items.admin.publication') }}</h2>
            <div class="form-field">
                <label for="status">{{ __('publication_items.admin.status') }}</label>
                <select id="status" name="status" required>
                    <option value="draft" @selected(old('status', $publication?->status ?? 'draft') === 'draft')>{{ __('publication_items.admin.draft') }}</option>
                    <option value="published" @selected(old('status', $publication?->status) === 'published')>{{ __('publication_items.admin.published') }}</option>
                </select>
            </div>
            <div class="form-field">
                <label for="published_at">{{ __('publication_items.admin.published_at') }}</label>
                <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', $publication?->published_at?->format('Y-m-d\TH:i')) }}">
            </div>

            <hr>

            <h2>{{ __('publication_items.admin.cover_image') }}</h2>
            @if ($publication?->cover_image_path)
                <img class="current-cover" src="{{ Storage::disk('public')->url($publication->cover_image_path) }}" alt="">
                <label class="checkbox-field"><input type="checkbox" name="remove_cover_image" value="1" @checked(old('remove_cover_image'))> {{ __('publication_items.admin.remove_cover') }}</label>
            @endif
            <div class="form-field">
                <label for="cover_image">{{ __('publication_items.admin.select_cover') }}</label>
                <input id="cover_image" type="file" name="cover_image" accept="image/jpeg,image/png,image/webp">
                <small class="field-help">{{ __('publication_items.admin.cover_help') }}</small>
            </div>

            <hr>

            <h2>{{ __('publication_items.admin.document') }}</h2>
            @if ($publication?->pdf_path)
                <p><a href="{{ Storage::disk('public')->url($publication->pdf_path) }}" target="_blank" rel="noopener">{{ __('publication_items.admin.current_pdf') }}</a></p>
                <label class="checkbox-field"><input type="checkbox" name="remove_pdf" value="1" @checked(old('remove_pdf'))> {{ __('publication_items.admin.remove_pdf') }}</label>
            @endif
            <div class="form-field">
                <label for="pdf">{{ __('publication_items.admin.select_pdf') }}</label>
                <input id="pdf" type="file" name="pdf" accept="application/pdf">
                <small class="field-help">{{ __('publication_items.admin.pdf_help') }}</small>
            </div>
            <div class="form-field">
                <label for="external_url">{{ __('publication_items.admin.external_url') }}</label>
                <input id="external_url" type="url" name="external_url" value="{{ old('external_url', $publication?->external_url) }}" maxlength="2048" placeholder="https://">
                <small class="field-help">{{ __('publication_items.admin.external_url_help') }}</small>
            </div>

            <div class="editor-actions">
                <button type="submit" class="admin-button admin-button-primary">{{ __('publication_items.admin.save') }}</button>
                <a href="{{ route('admin.publications.index') }}" class="admin-button admin-button-secondary">{{ __('publication_items.admin.cancel') }}</a>
            </div>
        </section>
    </aside>
</div>

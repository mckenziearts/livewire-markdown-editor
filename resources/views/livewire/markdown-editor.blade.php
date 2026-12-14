<div data-markdown-editor class="w-full">
    <div
        x-data="{ preview: false }"
        data-markdown-editor-frame
        class="ring-1 ring-zinc-200 rounded-lg overflow-hidden dark:ring-white/20"
    >
        <div data-markdown-editor-header class="flex gap-4 border-b border-zinc-200 bg-zinc-50 dark:bg-white/6 dark:border-white/10">
            <!-- Tabs view Mode -->
            <div data-markdown-editor-tabs class="flex">
                <button
                    type="button"
                    data-markdown-editor-tab
                    :data-selected="!preview"
                    @click="preview = false"
                    :class="!preview ? 'text-zinc-900 ring-1 rounded-t-lg ring-zinc-200 dark:ring-white/10 dark:text-white bg-white dark:bg-white/10' : 'text-zinc-700 dark:text-zinc-300'"
                    class="px-4 py-2.5 text-sm font-medium transition hover:text-zinc-900 dark:hover:text-white"
                >
                    {{ __('livewire-markdown-editor::editor.write') }}
                </button>
                <button
                    type="button"
                    data-markdown-editor-tab
                    :data-selected="preview"
                    @click="preview = true"
                    :class="preview ? 'text-zinc-900 ring-1 rounded-t-lg ring-zinc-200 dark:ring-white/10 dark:text-white bg-white dark:bg-white/10' : 'text-zinc-700 dark:text-zinc-300'"
                    class="px-4 py-2.5 text-sm font-medium transition hover:text-zinc-900 dark:hover:text-white"
                >
                    {{ __('livewire-markdown-editor::editor.preview') }}
                </button>
            </div>

            <!-- Toolbar: only visible in write mode -->
            @if ($showToolbar)
                <div x-show="!preview" class="flex-1 flex justify-end">
                    <markdown-toolbar
                        data-markdown-editor-toolbar
                        for="markdown-textarea-{{ $this->getId() }}"
                        class="flex items-center gap-1 px-2"
                    >
                        <md-header>
                            <button type="button" data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300" title="{{ __('livewire-markdown-editor::editor.toolbars.heading') }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.heading') }}">
                                <x-phosphor-text-h class="size-5" aria-hidden="true" />
                            </button>
                        </md-header>

                        <md-bold>
                            <button type="button" data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300" title="{{ __('livewire-markdown-editor::editor.toolbars.bold') }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.bold') }}">
                                <x-phosphor-text-b class="size-5" aria-hidden="true" />
                            </button>
                        </md-bold>

                        <md-italic>
                            <button type="button" data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300" title="{{ __('livewire-markdown-editor::editor.toolbars.italic') }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.italic') }}">
                                <x-phosphor-text-italic class="size-5" aria-hidden="true" />
                            </button>
                        </md-italic>

                        <md-quote>
                            <button type="button" data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors text-zinc-700 dark:text-zinc-300" title="{{ __('livewire-markdown-editor::editor.toolbars.quote') }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.quote') }}">
                                <x-phosphor-quotes class="size-5" aria-hidden="true" />
                            </button>
                        </md-quote>

                        <md-code>
                            <button type="button" data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors text-zinc-700 dark:text-zinc-300" title="{{ __('livewire-markdown-editor::editor.toolbars.code') }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.code') }}">
                                <x-phosphor-code-simple class="size-5" aria-hidden="true" />
                            </button>
                        </md-code>

                        <md-link>
                            <button type="button" data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors text-zinc-700 dark:text-zinc-300" title="{{ __('livewire-markdown-editor::editor.toolbars.link') }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.link') }}">
                                <x-phosphor-link class="size-5" aria-hidden="true" />
                            </button>
                        </md-link>

                        <div data-markdown-editor-separator class="w-px h-5 bg-zinc-200 dark:bg-zinc-700 mx-1.5"></div>

                        <md-unordered-list>
                            <button type="button" data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors text-zinc-700 dark:text-zinc-300" title="{{ __('livewire-markdown-editor::editor.toolbars.unordered_list') }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.unordered_list') }}">
                                <x-phosphor-list-bullets class="size-5" aria-hidden="true" />
                            </button>
                        </md-unordered-list>

                        <md-ordered-list>
                            <button type="button" data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors text-zinc-700 dark:text-zinc-300" title="{{ __('livewire-markdown-editor::editor.toolbars.ordered_list') }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.ordered_list') }}">
                                <x-phosphor-list-numbers class="size-5" aria-hidden="true" />
                            </button>
                        </md-ordered-list>

                        <md-task-list>
                            <button type="button" data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300" title="{{ __('livewire-markdown-editor::editor.toolbars.task_list') }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.task_list') }}">
                                <x-phosphor-list-checks class="size-5" aria-hidden="true" />
                            </button>
                        </md-task-list>

                        <div data-markdown-editor-separator class="w-px h-5 bg-zinc-200 dark:bg-zinc-700 mx-1.5"></div>

                        <md-mention>
                            <button type="button" data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300" title="{{ __('livewire-markdown-editor::editor.toolbars.mention') }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.mention') }}">
                                <x-phosphor-at-duotone class="size-5" aria-hidden="true" />
                            </button>
                        </md-mention>

                        @if ($showUpload)
                            @php
                                $uploadConfig = config('livewire-markdown-editor.upload');
                                $acceptAttribute = $uploadConfig['images_only']
                                    ? 'image/*'
                                    : collect($uploadConfig['allowed_extensions'])->map(fn ($ext) => '.'.$ext)->implode(',');
                            @endphp

                            <label data-markdown-editor-button class="p-1 rounded hover:bg-zinc-100 dark:hover:bg-zinc-700 cursor-pointer text-zinc-700 dark:text-zinc-300 focus-within:ring-2 focus-within:ring-accent" title="{{ __('livewire-markdown-editor::editor.toolbars.attach_files') }}">
                                <input type="file" wire:model="attachments" multiple accept="{{ $acceptAttribute }}" aria-label="{{ __('livewire-markdown-editor::editor.toolbars.attach_files') }}" class="sr-only">
                                <x-phosphor-images-duotone class="size-5" aria-hidden="true" />
                            </label>
                        @endif
                    </markdown-toolbar>
                </div>
            @endif
        </div>

        <!-- Textarea (mode Write) -->
        <textarea
            x-show="!preview"
            data-markdown-editor-textarea
            id="markdown-textarea-{{ $this->getId() }}"
            wire:model.live.debounce.500ms="content"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            aria-label="{{ $label ?? __('livewire-markdown-editor::editor.label') }}"
            @class([
                'w-full h-auto p-3 border-0 max-h-138 resize-y focus:outline-none focus:ring-0 focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent text-zinc-700 bg-white dark:bg-white/10 dark:text-zinc-300 placeholder:text-zinc-400 dark:placeholder:text-zinc-500',
                $class
            ])
        ></textarea>

        <!-- Preview -->
        <div
            x-show="preview"
            data-markdown-editor-preview
            class="p-4 min-h-50"
            wire:loading.class="opacity-50"
        >
            @if (blank($content))
                <div class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                    {{ __('livewire-markdown-editor::editor.empty_preview') }}
                </div>
            @else
                <div class="prose max-w-none dark:prose-invert prose-headings:font-heading prose-emerald">
                    {!! $this->parsedContent !!}
                </div>
            @endif
        </div>
    </div>
    <div data-markdown-editor-footer class="mt-2 flex items-center justify-between">
        <a href="https://docs.github.com/en/get-started/writing-on-github/getting-started-with-writing-and-formatting-on-github/basic-writing-and-formatting-syntax" target="_blank" data-markdown-editor-help class="inline-flex items-center px-2 py-0.5 gap-1.5 bg-zinc-100 hover:bg-zinc-200/70 rounded text-zinc-700 dark:text-zinc-300 dark:bg-white/10 dark:hover:bg-white/20">
            <x-phosphor-markdown-logo-duotone class="size-5" aria-hidden="true" />
            <span class="text-xs font-medium">
                {{ __('livewire-markdown-editor::editor.styling') }}
            </span>
        </a>

        @if ($showUpload)
            <div data-markdown-editor-uploading wire:loading.flex wire:target="attachments" class="flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                <svg
                    class="animate-spin size-4 text-accent"
                    fill="none"
                    viewBox="0 0 24 24"
                >
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    />
                </svg>
                {{ __('livewire-markdown-editor::editor.uploading') }}
            </div>
        @endif
    </div>
</div>

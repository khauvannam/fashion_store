<?php

use Livewire\Attributes\Modelable;
use Livewire\Volt\Component;

new class extends component {

    #[Modelable]
    public string $content = '';

    public ?string $unique = null;

    public function mount(): void
    {
        if ($this->unique === null) {
            $this->unique = uniqid();
        }
    }

    public function submit(): void
    {
        // Parse the content and move images from 'tmp' to a permanent folder
        $doc = new DOMDocument();
        @$doc->loadHTML($this->content);
        $images = $doc->getElementsByTagName('img');

        $randomFolder = 'images/' . $this->unique;

        foreach ($images as $image) {
            $src = $image->getAttribute('src');
            $filePath = str_replace(Storage::url(''), '', $src);

            // Move only temporary files
            if (str_starts_with($filePath, 'tmp/' . $this->unique) && Storage::disk('public')->exists($filePath)) {
                $newPath = $this->unique . '/' . basename($filePath);
                Storage::disk('public')->move($filePath, $newPath);
                $image->setAttribute('src', Storage::url($newPath));
            }
        }

        // Update the content with new image paths
        $this->content = $doc->saveHTML();
    }
}
?>

<div class="">
    <div wire:ignore>
        <textarea wire:model.lazy="content" id="message" wire:key="wysiwyg-message">{{$content}}</textarea>
    </div>

    <p>{{$content}}</p>
</div>


@push('scripts')
    <script type="module">
        import {
            Bold,
            ClassicEditor,
            Essentials,
            Font,
            GeneralHtmlSupport,
            Italic,
            Paragraph,
            Style,
            FileRepository,
            Image,
            ImageCaption,
            ImageStyle,
            ImageUpload,
            MediaEmbed,
        } from "{{ asset('assets/vendor/ckeditor5.js') }}";


        class UploadFileAdapter {
            constructor(loader) {
                this.loader = loader;
            }

            upload() {
                return this.loader.file
                    .then(file => new Promise((resolve, reject) => {
                        const unique = @this.
                        get('unique');
                        const formData = new FormData();
                        formData.append('upload', file);

                        fetch('/api/ckeditor-temp-upload?unique=' + unique ?? '', {
                            method: 'POST',
                            body: formData
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.url) {
                                    resolve({
                                        default: data.url // URL to display the image in CKEditor
                                    });
                                } else {
                                    reject(data.message || 'Failed to upload');
                                }
                            })
                            .catch(error => reject(error));
                    }));
            }

            // Optional: Handle file abort (e.g., user cancels upload)
            abort() {
                console.log('Upload aborted');
            }
        }

        function UploadFileAdapterPlugin(editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = loader => {
                return new UploadFileAdapter(loader);
            };
        }

        ClassicEditor
            .create(document.querySelector('#message'), {
                extraPlugins: [UploadFileAdapterPlugin],
                plugins: [Style, Essentials, Paragraph, Bold, Italic, Font, GeneralHtmlSupport, FileRepository, Image, ImageCaption, ImageStyle, ImageUpload, MediaEmbed],

                toolbar: [
                    'undo', 'redo', '|', // Undo/Redo
                    'bold', 'italic', '|', // Basic text formatting
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', '|', // Font controls
                    'style', '|', // Style plugin
                    'imageUpload', 'mediaEmbed', '|', // Image and media embed
                    'imageStyle:alignLeft', 'imageStyle:full', 'imageStyle:alignRight', '|', // Image styles
                    'imageCaption', // Image captioning
                ],

                licenseKey: 'eyJhbGciOiJFUzI1NiJ9.eyJleHAiOjE3MzU4NjIzOTksImp0aSI6IjU5OGNmYzk3LTcwNzMtNDA0My05NTgyLWUyZjVkNmQxYjRlYSIsInVzYWdlRW5kcG9pbnQiOiJodHRwczovL3Byb3h5LWV2ZW50LmNrZWRpdG9yLmNvbSIsImRpc3RyaWJ1dGlvbkNoYW5uZWwiOlsiY2xvdWQiLCJkcnVwYWwiLCJzaCJdLCJ3aGl0ZUxhYmVsIjp0cnVlLCJsaWNlbnNlVHlwZSI6InRyaWFsIiwiZmVhdHVyZXMiOlsiKiJdLCJ2YyI6ImFjYmYwZGJhIn0.gk0TLH8QK4kT__FRuPSpdFBKCPdgttkVymMvD1VA-vD_ycMjHSwB81Se8gUtdcZaJSFPafnwgwaLDX1AU-lk6w',
                image: {
                    styles: [
                        'alignLeft', 'full', 'alignRight'
                    ],
                    toolbar: ['imageTextAlternative', 'imageStyle:alignLeft', 'imageStyle:full', 'imageStyle:alignRight']
                },
                style: {
                    definitions: [
                        {
                            name: 'Article category',
                            element: 'h3',
                            classes: ['category']
                        },
                        {
                            name: 'Info box',
                            element: 'p',
                            classes: ['info-box']
                        },
                    ]
                }
            })
            .then(editor => {
                editor.model.document.on('change:data', () => {
                    @this.
                    set('content', editor.getData());
                })
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush

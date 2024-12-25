<?php

namespace App\Livewire\Forms\Admin;

use Livewire\Attributes\Validate;
use Livewire\Form;

class ArticleForm extends Form
{

    #[Validate('required|string|max:255')]
    public string $title;

    #[Validate('required|string|max:255')]
    public string $description;

    #[Validate('required|string|max:255')]
    public string $img_url;

    #[Validate('required|string')]
    public string $content;

    #[Validate('int|exists:users,id')]
    public int $user_id;
}

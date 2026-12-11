<?php

namespace App\Http\Requests;

use App\Models\Article;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class SaveArticleRequest extends FormRequest
{
    public function authorize(): Response
    {
        $article = $this->route('article');

        return $article
            ? Gate::inspect('update', $article)
            : Gate::inspect('create', Article::class);
    }

    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? 'sometimes|required' : 'required';

        return [
            'name' => $presence.'|string|min:2|max:255',
            'date' => $presence.'|date',
            'preview_image' => 'nullable|string|max:255',
            'full_image' => 'nullable|string|max:255',
            'shortDesc' => $presence.'|string|max:200',
            'desc' => $presence.'|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Поле "Заголовок" обязательно для заполнения',
            'name.min'           => 'Поле "Заголовок" должно содержать минимум 2 символа',
            'date.required'      => 'Поле "Дата" обязательно для заполнения',
            'shortDesc.required' => 'Поле "Краткое описание" обязательно для заполнения',
            'desc.required'      => 'Поле "Полное описание" обязательно для заполнения',
        ];
    }
}

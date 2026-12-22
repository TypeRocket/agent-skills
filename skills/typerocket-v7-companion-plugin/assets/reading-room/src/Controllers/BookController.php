<?php

namespace Example\ReadingRoom\Controllers;

use Example\ReadingRoom\Models\Book;
use TypeRocket\Controllers\WPPostController;
use TypeRocket\Utility\Validator;

class BookController extends WPPostController
{
    protected $modelClass = Book::class;

    public function onValidateSave(): bool
    {
        $name = $this->getFields('rr_book_details.author_name');
        $validator = new Validator(
            ['rr_book_details.author_name' => 'required:strong|max:100'],
            ['rr_book_details' => ['author_name' => is_string($name) ? $name : '']]
        );

        if (!$validator->validate()) {
            $validator->respondWithErrors();
            return false;
        }

        return true;
    }

    public function catalog(): array
    {
        $books = (new Book())->published()->where('post_password', '')->take(20)->get();
        $items = [];

        foreach ($books ?? [] as $book) {
            $items[] = [
                'title' => $book->post_title,
                'url' => get_permalink($book->getID()),
            ];
        }

        return ['books' => $items];
    }
}

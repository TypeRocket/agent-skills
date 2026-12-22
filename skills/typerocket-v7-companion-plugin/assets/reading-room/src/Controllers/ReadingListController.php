<?php

namespace Example\ReadingRoom\Controllers;

use Example\ReadingRoom\Models\ReadingList;
use Example\ReadingRoom\Schema;
use TypeRocket\Controllers\Controller;
use TypeRocket\Http\Redirect;
use TypeRocket\Http\Request;
use TypeRocket\Template\TemplateEngine;
use TypeRocket\Template\View;
use TypeRocket\Utility\Validator;

class ReadingListController extends Controller
{
    public function index(): View
    {
        $this->authorize();

        return $this->view('index', [
            'lists' => (new ReadingList())->orderBy('id', 'DESC')->take(50)->get(),
        ]);
    }

    public function add(): View
    {
        $this->authorize();

        return $this->form(new ReadingList(), 'create', 'Add reading list');
    }

    public function edit(mixed $id = null): View
    {
        $this->authorize();

        return $this->form($this->find($id), 'update', 'Save reading list');
    }

    public function create(Request $request): Redirect
    {
        $this->authorize($request);
        $list = new ReadingList();
        $name = $this->validatedName($request);

        if ($list->create(['name' => $name]) === false) {
            wp_die('The reading list could not be created.', '', ['response' => 500]);
        }

        return tr_redirect()->toPage('rr_reading_lists', 'index');
    }

    public function update(Request $request, mixed $id = null): Redirect
    {
        $this->authorize($request);
        $list = $this->find($id);
        $name = $this->validatedName($request);

        if ($list->update(['name' => $name]) === false) {
            wp_die('The reading list could not be updated.', '', ['response' => 500]);
        }

        return tr_redirect()->toPage('rr_reading_lists', 'index');
    }

    private function authorize(?Request $request = null): void
    {
        if (!current_user_can('manage_options')) {
            wp_die('You cannot manage reading lists.', '', ['response' => 403]);
        }

        if ($request && !$request->checkNonce()) {
            wp_die('Reload the form and try again.', '', ['response' => 403]);
        }

        if (!Schema::isReady()) {
            wp_die('The Reading Room database migration needs attention.', '', ['response' => 503]);
        }
    }

    private function find(mixed $id): ReadingList
    {
        $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id === false) {
            wp_die('Reading list not found.', '', ['response' => 404]);
        }

        $record = (new ReadingList())->findById($id);

        if (!$record instanceof ReadingList) {
            wp_die('Reading list not found.', '', ['response' => 404]);
        }

        return $record;
    }

    private function validatedName(Request $request): string
    {
        $input = $request->getFields('name');
        $name = is_string($input) ? sanitize_text_field($input) : '';
        $validator = new Validator(['name' => 'required|max:100'], ['name' => $name]);

        $validator->validate(true)->redirectWithErrorsIfFailed();

        return $name;
    }

    private function form(ReadingList $list, string $action, string $button): View
    {
        return $this->view('form', ['form' => tr_form($list, $action), 'button' => $button]);
    }

    private function view(string $file, array $data): View
    {
        return View::new(dirname(__DIR__, 2) . '/views/' . $file . '.php', $data)
            ->setEngine(TemplateEngine::class);
    }
}

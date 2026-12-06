<?php

namespace Machinjiri\Installer\StarterKits;

class Todo
{
    public static function files(): array
    {
        return [
            'routes' => [
                'file' => '/routes/web.php',
                'template' => self::routesTemplate(),
            ],
            'todo' => [
                'file' => '/resources/views/todo.view.php',
                'template' => self::todoTemplate(),
            ],
            'todo-controller' => [
                'file' => '/app/Http/Controllers/TodoController.php',
                'template' => self::controllerTemplate(),
            ],
            'layout' => [
                'file' => '/resources/views/layouts/todo.layout.php',
                'template' => self::layoutTemplate(),
            ],
            'css' => [
                'file' => '/public/src/css/main.css',
                'template' => self::stylesTemplate(),
            ],
            'js' => [
                'file' => '/public/src/js/app.js',
                'template' => self::scriptTemplate(),
            ],
        ];
    }

    private static function routesTemplate(): string
    {
        return <<<'PHP'
<?php

use App\Http\Controllers\TodoController;
use Mlangeni\Machinjiri\Core\Routing\Router;

Router::get('/', [TodoController::class, 'index'], 'todo.index');

Router::dispatch();
PHP;
    }

    private static function controllerTemplate(): string
    {
        return <<<'PHP'
<?php

namespace App\Http\Controllers;

use Mlangeni\Machinjiri\Core\Artisans\Base\AbstractController;
use Mlangeni\Machinjiri\Core\Http\HttpRequest;
use Mlangeni\Machinjiri\Core\Http\HttpResponse;

class TodoController extends AbstractController
{
    public function index(HttpRequest $request, HttpResponse $response)
    {
        return $this->view('todo');
    }
}
PHP;
    }

    private static function todoTemplate(): string
    {
        return <<<'PHP'
<?php use Mlangeni\Machinjiri\Core\Views\View; ?>

@extends('layouts.todo')

@section('content')
<main class="app-shell">
  <header class="app-header">
    <a class="brand" href="/" aria-label="Daymark home">daymark<span>.</span></a>
    <span class="local-badge"><span aria-hidden="true"></span> Your personal space</span>
  </header>

  <section class="intro" aria-labelledby="page-title">
    <p class="eyebrow">A LITTLE MORE FOCUS</p>
    <h1 id="page-title">Make room for<br><span>what matters.</span></h1>
    <p class="intro-copy">A calm place to gather your thoughts and take the next small step.</p>
  </section>

  <section class="todo-panel" aria-label="Your tasks">
    <form class="todo-form" id="todo-form">
      <label class="sr-only" for="todo-input">Add a task</label>
      <input id="todo-input" name="task" type="text" maxlength="140" placeholder="What needs doing?" autocomplete="off" required>
      <button class="add-button" type="submit"><span aria-hidden="true">+</span> Add task</button>
    </form>

    <p class="storage-message" id="storage-message" role="status" aria-live="polite">Tasks are saved in this browser.</p>

    <div class="list-toolbar">
      <p class="task-count" id="task-count">0 tasks left</p>
      <div class="filters" role="group" aria-label="Filter tasks">
        <button type="button" data-filter="all" aria-pressed="true">All</button>
        <button type="button" data-filter="active" aria-pressed="false">Active</button>
        <button type="button" data-filter="completed" aria-pressed="false">Completed</button>
      </div>
    </div>

    <ul class="todo-list" id="todo-list" aria-label="Task list"></ul>
    <div class="empty-state" id="empty-state">
      <span class="empty-icon" aria-hidden="true">✦</span>
      <h2 id="empty-title">A fresh start.</h2>
      <p id="empty-copy">Add a task above and take it one step at a time.</p>
    </div>

    <footer class="list-footer">
      <span id="completed-count">Nothing completed yet</span>
      <button class="clear-button" id="clear-completed" type="button" hidden>Clear completed</button>
    </footer>
  </section>

  <p class="privacy-note">Your list stays on this device. No account needed.</p>
</main>
@endsection
PHP;
    }

    private static function layoutTemplate(): string
    {
        return <<<'HTML'
<?php use Mlangeni\Machinjiri\Core\Views\View; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F8F5F1">
    <title>Daymark - A little more focus</title>
    <?= style('css/main.css') ?>
</head>
<body>
    @yield('content')
    <?= script('js/app.js') ?>
</body>
</html>
HTML;
    }

    private static function stylesTemplate(): string
    {
        return <<<'CSS'
:root {
    color-scheme: light;
    --bg: #F8F5F1;
    --panel: #FFFFFF;
    --panel-strong: #FFFFFF;
    --border: #E7DED4;
    --primary: #A84D32;
    --primary-strong: #7C3422;
    --primary-soft: #F8E9E2;
    --text: #26211E;
    --muted: #6F665F;
    --success: #2F7D5B;
    --shadow: 0 18px 40px rgba(86, 54, 41, 0.12);
}

@media (prefers-color-scheme: dark) {
    :root {
        color-scheme: dark;
        --bg: #171311;
        --panel: #201B18;
        --panel-strong: #28211D;
        --border: #3C332E;
        --primary: #D98A62;
        --primary-strong: #F1B18E;
        --primary-soft: #4A2E24;
        --text: #F5F0EB;
        --muted: #BBB1A8;
        --success: #72C69A;
        --shadow: 0 18px 40px rgba(0, 0, 0, 0.38);
    }
}

* {
    box-sizing: border-box;
}

body {
    min-width: 320px;
    min-height: 100vh;
    margin: 0;
    padding: 0 1.25rem;
    color: var(--text);
    background:
        radial-gradient(ellipse at 12% 0%, var(--primary-soft), transparent 34rem),
        var(--bg);
    font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    -webkit-font-smoothing: antialiased;
}

button,
input {
    font: inherit;
}

button:focus-visible,
input:focus-visible,
a:focus-visible {
    outline: 3px solid var(--primary);
    outline-offset: 3px;
}

.app-shell {
    width: min(100%, 760px);
    margin: 0 auto;
    padding-bottom: 4rem;
}

.app-header {
    min-height: 84px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.brand {
    color: var(--text);
    font-size: 1.2rem;
    font-weight: 800;
    letter-spacing: -.06em;
    text-decoration: none;
}

.brand span {
    color: var(--primary);
}

.local-badge {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    color: var(--muted);
    font-size: .75rem;
}

.local-badge span {
    width: .5rem;
    height: .5rem;
    border-radius: 50%;
    background: var(--success);
}

.intro {
    padding: 3.75rem 0 2.1rem;
}

.eyebrow {
    margin: 0 0 .85rem;
    color: var(--primary);
    font-size: .68rem;
    font-weight: 750;
    letter-spacing: .16em;
}

.intro h1 {
    margin: 0;
    font-size: clamp(2.6rem, 8vw, 4.4rem);
    font-weight: 720;
    letter-spacing: -.075em;
    line-height: .98;
}

.intro h1 span {
    color: var(--primary);
}

.intro-copy {
    max-width: 30rem;
    margin: 1.1rem 0 0;
    color: var(--muted);
    font-size: .95rem;
    line-height: 1.65;
}

.todo-panel {
    padding: 1.45rem;
    border: 1px solid var(--border);
    border-radius: 1.25rem;
    background: var(--panel);
    box-shadow: var(--shadow);
}

.todo-form {
    display: flex;
    gap: .65rem;
}

.todo-form input {
    min-width: 0;
    flex: 1;
    height: 3.15rem;
    padding: 0 1rem;
    border: 1px solid var(--border);
    border-radius: .75rem;
    color: var(--text);
    background: var(--panel-strong);
}

.todo-form input::placeholder {
    color: var(--muted);
    opacity: .8;
}

.add-button {
    min-height: 3.15rem;
    padding: 0 1.1rem;
    border: 0;
    border-radius: .75rem;
    color: var(--bg);
    background: var(--primary-strong);
    font-size: .82rem;
    font-weight: 700;
    cursor: pointer;
    transition: transform .18s ease, background .18s ease;
}

.add-button:hover {
    background: var(--primary);
    transform: translateY(-1px);
}

.add-button span {
    margin-right: .25rem;
    font-size: 1.1rem;
    vertical-align: -1px;
}

.storage-message {
    min-height: 1rem;
    margin: .65rem 0 1.2rem;
    color: var(--muted);
    font-size: .68rem;
}

.storage-message[data-error="true"] {
    color: var(--primary-strong);
}

.list-toolbar,
.list-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
}

.list-toolbar {
    padding-bottom: .85rem;
    border-bottom: 1px solid var(--border);
}

.task-count {
    margin: 0;
    color: var(--text);
    font-size: .78rem;
    font-weight: 700;
}

.filters {
    display: flex;
    gap: .25rem;
    padding: .2rem;
    border-radius: .65rem;
    background: var(--bg);
}

.filters button,
.clear-button {
    border: 0;
    color: var(--muted);
    background: transparent;
    font-size: .7rem;
    cursor: pointer;
}

.filters button {
    padding: .42rem .6rem;
    border-radius: .45rem;
}

.filters button[aria-pressed="true"] {
    color: var(--primary-strong);
    background: var(--panel);
    box-shadow: 0 1px 3px rgba(86, 54, 41, .12);
    font-weight: 700;
}

.todo-list {
    display: grid;
    margin: 0;
    padding: 0;
    list-style: none;
}

.todo-item {
    min-width: 0;
    display: flex;
    align-items: center;
    gap: .8rem;
    padding: .95rem .15rem;
    border-bottom: 1px solid var(--border);
    animation: arrive .18s ease-out;
}

@keyframes arrive {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
}

.task-check {
    width: 1.15rem;
    height: 1.15rem;
    flex: 0 0 auto;
    margin: 0;
    accent-color: var(--success);
    cursor: pointer;
}

.task-title {
    min-width: 0;
    flex: 1;
    overflow-wrap: anywhere;
    color: var(--text);
    font-size: .86rem;
    line-height: 1.45;
}

.todo-item.is-complete .task-title {
    color: var(--muted);
    text-decoration: line-through;
    text-decoration-color: var(--primary);
}

.remove-button {
    padding: .35rem .45rem;
    border: 0;
    border-radius: .4rem;
    color: var(--muted);
    background: transparent;
    font-size: .7rem;
    cursor: pointer;
}

.remove-button:hover {
    color: var(--primary-strong);
    background: var(--primary-soft);
}

.empty-state {
    padding: 2.4rem 1rem;
    text-align: center;
}

.empty-icon {
    display: inline-grid;
    width: 2.5rem;
    height: 2.5rem;
    place-items: center;
    border-radius: .85rem;
    color: var(--primary);
    background: var(--primary-soft);
    font-size: 1.2rem;
}

.empty-state h2 {
    margin: .8rem 0 .25rem;
    font-size: .9rem;
    letter-spacing: -.02em;
}

.empty-state p {
    margin: 0;
    color: var(--muted);
    font-size: .76rem;
}

.list-footer {
    min-height: 3.4rem;
    color: var(--muted);
    font-size: .68rem;
}

.clear-button {
    padding: .4rem 0 .4rem .5rem;
}

.clear-button:hover {
    color: var(--primary-strong);
}

.privacy-note {
    margin: 1rem 0;
    color: var(--muted);
    font-size: .68rem;
    text-align: center;
}

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    clip-path: inset(50%);
}

@media (max-width: 520px) {
    body {
        padding: 0 1rem;
    }

    .intro {
        padding-top: 2.7rem;
    }

    .todo-panel {
        padding: 1rem;
    }

    .todo-form {
        flex-direction: column;
    }

    .add-button {
        width: 100%;
    }

    .list-toolbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .filters {
        width: 100%;
    }

    .filters button {
        flex: 1;
    }
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}
CSS;
    }

    private static function scriptTemplate(): string
    {
        return <<<'JS'
(() => {
    const storageKey = 'machinjiri-todo-items';
    const form = document.getElementById('todo-form');
    const input = document.getElementById('todo-input');
    const list = document.getElementById('todo-list');
    const emptyState = document.getElementById('empty-state');
    const emptyTitle = document.getElementById('empty-title');
    const emptyCopy = document.getElementById('empty-copy');
    const taskCount = document.getElementById('task-count');
    const completedCount = document.getElementById('completed-count');
    const clearCompleted = document.getElementById('clear-completed');
    const storageMessage = document.getElementById('storage-message');
    const filterButtons = Array.from(document.querySelectorAll('[data-filter]'));
    let activeFilter = 'all';
    let todos = [];

    function showStorageError(message) {
        storageMessage.textContent = message;
        storageMessage.dataset.error = 'true';
    }

    function saveTodos() {
        try {
            localStorage.setItem(storageKey, JSON.stringify(todos));
            storageMessage.textContent = 'Tasks are saved in this browser.';
            delete storageMessage.dataset.error;
        } catch (error) {
            console.error('Unable to save todo items to local storage.', error);
            showStorageError('Could not save your changes. They may be lost when you leave this page.');
        }
    }

    function loadTodos() {
        try {
            const saved = localStorage.getItem(storageKey);
            if (saved === null) {
                return;
            }

            const parsed = JSON.parse(saved);
            if (!Array.isArray(parsed)) {
                throw new Error('Saved todo data is not a list.');
            }

            todos = parsed.filter((todo) =>
                todo
                && typeof todo.id === 'string'
                && typeof todo.text === 'string'
                && typeof todo.completed === 'boolean'
            );
            if (todos.length !== parsed.length) {
                showStorageError('Some saved items were invalid and could not be displayed.');
            }
        } catch (error) {
            console.error('Unable to load todo items from local storage.', error);
            todos = [];
            showStorageError('Saved tasks could not be loaded. Add a task to start a new list.');
        }
    }

    function visibleTodos() {
        if (activeFilter === 'active') {
            return todos.filter((todo) => !todo.completed);
        }
        if (activeFilter === 'completed') {
            return todos.filter((todo) => todo.completed);
        }
        return todos;
    }

    function render() {
        const remaining = todos.filter((todo) => !todo.completed).length;
        const completed = todos.length - remaining;
        const shownTodos = visibleTodos();

        taskCount.textContent = `${remaining} ${remaining === 1 ? 'task' : 'tasks'} left`;
        completedCount.textContent = completed
            ? `${completed} completed`
            : 'Nothing completed yet';
        clearCompleted.hidden = completed === 0;
        filterButtons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.filter === activeFilter));
        });

        list.replaceChildren();
        shownTodos.forEach((todo) => {
            const item = document.createElement('li');
            item.className = `todo-item${todo.completed ? ' is-complete' : ''}`;

            const checkbox = document.createElement('input');
            checkbox.className = 'task-check';
            checkbox.type = 'checkbox';
            checkbox.checked = todo.completed;
            checkbox.setAttribute('aria-label', `${todo.completed ? 'Mark' : 'Complete'}: ${todo.text}`);
            checkbox.addEventListener('change', () => {
                todo.completed = checkbox.checked;
                saveTodos();
                render();
            });

            const title = document.createElement('span');
            title.className = 'task-title';
            title.textContent = todo.text;

            const removeButton = document.createElement('button');
            removeButton.className = 'remove-button';
            removeButton.type = 'button';
            removeButton.textContent = 'Remove';
            removeButton.setAttribute('aria-label', `Remove: ${todo.text}`);
            removeButton.addEventListener('click', () => {
                todos = todos.filter((itemToKeep) => itemToKeep.id !== todo.id);
                saveTodos();
                render();
            });

            item.append(checkbox, title, removeButton);
            list.append(item);
        });

        const hasNoTasks = todos.length === 0;
        const hasNoFilteredTasks = !hasNoTasks && shownTodos.length === 0;
        emptyState.hidden = !hasNoTasks && !hasNoFilteredTasks;
        if (hasNoFilteredTasks) {
            emptyTitle.textContent = activeFilter === 'active' ? 'All caught up.' : 'No completed tasks yet.';
            emptyCopy.textContent = activeFilter === 'active'
                ? 'Enjoy the breathing room, or add another task.'
                : 'Complete a task and it will show up here.';
        } else {
            emptyTitle.textContent = 'A fresh start.';
            emptyCopy.textContent = 'Add a task above and take it one step at a time.';
        }
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const text = input.value.trim();
        if (!text) {
            input.focus();
            return;
        }

        todos.push({
            id: typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function'
                ? crypto.randomUUID()
                : `${Date.now()}-${Math.random().toString(16).slice(2)}`,
            text,
            completed: false,
        });
        saveTodos();
        render();
        form.reset();
        input.focus();
    });

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.filter;
            render();
        });
    });

    clearCompleted.addEventListener('click', () => {
        todos = todos.filter((todo) => !todo.completed);
        saveTodos();
        render();
    });

    loadTodos();
    render();
})();
JS;
    }
}

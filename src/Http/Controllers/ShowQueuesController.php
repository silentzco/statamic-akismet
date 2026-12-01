<?php

namespace Silentz\Akismet\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Statamic\Contracts\Forms\Form as FormContract;
use Statamic\Facades\Form;
use Statamic\Http\Controllers\Controller;
use Statamic\Support\Str;

class ShowQueuesController extends Controller
{
    public function __invoke()
    {
        $spamQueues = collect(Storage::directories('spam'))
            ->map(fn (string $path) => Form::find(Str::removeLeft($path, 'spam/')))
            ->filter()
            ->map(fn (FormContract $form) => [
                'count' => count(Storage::files("spam/{$form->handle()}")),
                'handle' => $form->handle(),
                'link' => cp_route('akismet.spam.index', ['form' => $form->handle()]),
                'title' => $form->title(),
            ])
            ->filter(fn (array $queue) => $queue['count'])
            ->values();

        return Inertia::render('akismet::Queues', ['queues' => $spamQueues]);
    }
}

<?php

namespace Silentz\Akismet\Http\Controllers\Spam;

use Inertia\Inertia;
use Silentz\Akismet\Spam\Submission;
use Statamic\Forms\Form;
use Statamic\Http\Controllers\CP\CpController;
use Statamic\Http\Controllers\CP\Forms\Concerns\ProvidesFormAbilities;
use Statamic\Http\Controllers\CP\Forms\Concerns\ProvidesFormProps;

class ShowSpamController extends CpController
{
    use ProvidesFormAbilities, ProvidesFormProps;

    public function __invoke(Form $form, string $id)
    {
        if (! $submission = Submission::createFromQueue($form, $id)->submission()) {
            return $this->pageNotFound();
        }

        $blueprint = $submission->blueprint();

        $fields = $blueprint->fields()->addValues(collect($submission->data())->all())->preProcess();

        return Inertia::render('forms/submissions/Show', [
            'form' => $this->formProps($form),
            'can' => $this->formAbilities($form),
            'id' => $submission->id(),
            'formTitle' => $form->title(),
            'status' => 'spam',
            'date' => $submission->date()->toIso8601String(),
            'blueprint' => $blueprint->toPublishArray(),
            'values' => $fields->values(),
            'meta' => $fields->meta(),
        ]);
    }
}

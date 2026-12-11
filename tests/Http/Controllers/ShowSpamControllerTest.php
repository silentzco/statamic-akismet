<?php

use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Form;
use Statamic\Facades\User;

it('shows a spam submission', function () {
    Storage::fake();
    Storage::put('spam/contact_us/1765465200.yaml', "email: spammer@example.com\nmessage: 'Buy now'\n");

    Blueprint::partialMock()
        ->shouldReceive('find')
        ->with('forms.contact_us')
        ->andReturn(Blueprint::makeFromFields([
            'email' => ['type' => 'text', 'display' => 'Email'],
            'message' => ['type' => 'textarea', 'display' => 'Message'],
        ])->setHandle('contact_us')->setNamespace('forms'));

    Form::make('contact_us')->title('Contact Us')->save();

    $this->actingAs(tap(User::make()->makeSuper())->save())
        ->get(cp_route('akismet.spam.show', ['form' => 'contact_us', 'id' => '1765465200']))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('forms/submissions/Show')
            ->where('form.handle', 'contact_us')
            ->where('can.viewSubmissions', true)
            ->where('id', '1765465200')
            ->where('formTitle', 'Contact Us')
            ->where('status', 'spam')
            ->where('values.email', 'spammer@example.com')
            ->where('values.message', 'Buy now')
            ->etc());
});

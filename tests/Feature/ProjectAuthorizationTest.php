<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Project;
use App\Models\User;

test('only the configured owner can manage projects', function () {
    config(['app.owner_email' => 'owner@example.com']);

    $owner = User::factory()->create(['email' => 'owner@example.com']);
    $otherUser = User::factory()->create();

    $this->get(route('projects.manage'))
        ->assertRedirect(route('login'));

    $this->actingAs($otherUser)
        ->get(route('projects.manage'))
        ->assertForbidden()
        ->assertSee('Back to Dashboard')
        ->assertSee('href="/dashboard"', false)
        ->assertSee('target="_top"', false);

    $this->actingAs($otherUser)
        ->withHeaders([
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandleInertiaRequests::class)->version(request()),
        ])
        ->get(route('projects.manage'))
        ->assertForbidden()
        ->assertHeader('X-Inertia', 'true')
        ->assertJsonPath('component', 'Errors/403');

    $this->actingAs($owner)
        ->get(route('projects.manage'))
        ->assertOk();
});

test('non-owners cannot create update or delete projects', function () {
    config(['app.owner_email' => 'owner@example.com']);

    $otherUser = User::factory()->create();
    $project = Project::create([
        'title' => 'Existing project',
        'description' => null,
        'category' => 'Portfolio',
        'project_url' => 'https://example.com',
    ]);

    $this->actingAs($otherUser)
        ->post(route('projects.store'), [
            'title' => 'Unauthorized project',
            'category' => 'Portfolio',
            'project_url' => 'https://example.com',
        ])
        ->assertForbidden();

    $this->put(route('projects.update', $project), [
        'title' => 'Updated project',
        'category' => 'Portfolio',
        'project_url' => 'https://example.com',
    ])->assertForbidden();

    $this->delete(route('projects.destroy', $project))
        ->assertForbidden();

    $this->assertDatabaseMissing('projects', ['title' => 'Unauthorized project']);
    $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Existing project']);
});

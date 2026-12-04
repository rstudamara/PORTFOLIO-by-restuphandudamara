<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProjectPageTest extends TestCase
{
    public function test_every_project_page_renders_and_home_links_to_it(): void
    {
        $home = $this->get('/')->assertOk();

        foreach (config('projects') as $slug => $project) {
            $home->assertSee(route('projects.show', $slug), false);
            $this->get("/projects/$slug")->assertOk()->assertSee($project['name'])
                ->assertSee('id="screens-title"', false); // every project has a screens section, even if it's still "in progress"
        }
    }

    public function test_prev_and_next_follow_bento_order_and_wrap(): void
    {
        $slugs = array_keys(config('projects'));
        [$first, $second, $last] = [$slugs[0], $slugs[1], end($slugs)];

        $this->get("/projects/$first")
            ->assertSee('href="' . route('projects.show', $last) . '" rel="prev"', false)
            ->assertSee('href="' . route('projects.show', $second) . '" rel="next"', false);
    }

    public function test_cover_shows_unless_the_live_site_is_embedded(): void
    {
        $this->get('/projects/nursima')->assertSee(asset(config('projects.nursima.image')), false);
        $this->get('/projects/jejak')->assertDontSee(asset(config('projects.jejak.image')), false);
    }

    public function test_live_screen_embeds_the_live_site(): void
    {
        $this->get('/projects/jejak')
            ->assertSee('<iframe src="https://jejak-by-raxiemstudio.vercel.app"', false);
    }

    public function test_no_placeholder_reaches_the_page_in_either_language(): void
    {
        foreach (['en', 'id'] as $locale) {
            $this->withCookie('locale', $locale)->get('/')->assertDontSee('[add');
            foreach (array_keys(config('projects')) as $slug) {
                $this->withCookie('locale', $locale)->get("/projects/$slug")->assertDontSee('[add');
            }
        }
    }

    public function test_unknown_project_is_not_found(): void
    {
        $this->get('/projects/unknown')->assertNotFound();
    }
}

<?php

namespace Tests\Unit;

use App\Models\PortfolioData;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function test_portfolio_data_returns_project_by_tag(): void
    {
        $portfolio = new PortfolioData([
            'projects' => [
                ['title' => 'Laravel App', 'tags' => ['Laravel', 'MySQL']],
                ['title' => 'UI Prototype', 'tags' => ['Figma']],
            ],
        ]);

        $projects = $portfolio->getProjects('Laravel');

        self::assertCount(1, $projects);
        self::assertSame('Laravel App', $projects[0]['title']);
    }

    public function test_portfolio_data_uses_safe_defaults(): void
    {
        $portfolio = new PortfolioData([]);

        self::assertSame('Perdi', $portfolio->getName());
        self::assertSame([], $portfolio->getProjects());
        self::assertSame([], $portfolio->getExperience());
    }
}

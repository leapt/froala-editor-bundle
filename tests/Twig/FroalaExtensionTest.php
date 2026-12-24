<?php

declare(strict_types=1);

namespace Leapt\FroalaEditorBundle\Tests\Twig;

use Leapt\FroalaEditorBundle\DependencyInjection\Configuration;
use Leapt\FroalaEditorBundle\Twig\FroalaExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Asset\Packages;
use Symfony\Component\Asset\PathPackage;
use Symfony\Component\Asset\VersionStrategy\EmptyVersionStrategy;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

final class FroalaExtensionTest extends TestCase
{
    public function testFroalaDisplayWithCss(): void
    {
        self::assertSame(
            '<link href="/bundles/froala/css/froala_style.min.css" rel="stylesheet" type="text/css" /><div class="fr-view"><p>Hello</p></div>',
            $this->render(true),
        );
    }

    public function testFroalaDisplayWithoutCss(): void
    {
        self::assertSame('<div class="fr-view"><p>Hello</p></div>', $this->render(false));
    }

    private function render(bool $includeCss): string
    {
        $twig = new Environment(new ArrayLoader(['index' => '{{ froala_display(html) }}']), ['strict_variables' => true]);
        $twig->addExtension(new FroalaExtension(
            new ParameterBag([
                Configuration::NODE_ROOT . '.includeCSS' => $includeCss,
                Configuration::NODE_ROOT . '.basePath'   => '/bundles/froala/',
            ]),
            new Packages(new PathPackage('/', new EmptyVersionStrategy())),
        ));

        return $twig->render('index', ['html' => '<p>Hello</p>']);
    }
}

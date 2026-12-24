<?php

declare(strict_types=1);

namespace Leapt\FroalaEditorBundle\Tests\Twig;

use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Twig\Extension\AssetExtension;
use Symfony\Component\Asset\Packages;
use Symfony\Component\Asset\PathPackage;
use Symfony\Component\Asset\VersionStrategy\EmptyVersionStrategy;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\Loader\ChainLoader;
use Twig\Loader\FilesystemLoader;

final class FroalaWidgetTest extends TestCase
{
    public function testRenderWidget(): void
    {
        $html = $this->render();

        self::assertStringContainsString('<textarea id="content">&lt;p&gt;Hello&lt;/p&gt;</textarea>', $html);
        self::assertStringContainsString('href="/froala/css/froala_editor.min.css"', $html);
        self::assertStringContainsString('href="/froala/css/themes/dark.min.css"', $html);
        self::assertStringContainsString('href="/froala/css/plugins/table.min.css"', $html);
        self::assertStringContainsString('src="/froala/js/languages/fr.js"', $html);
        self::assertStringContainsString('src="/froala/js/plugins/table.min.js"', $html);
        self::assertStringContainsString('src="/custom.js"', $html);
        self::assertStringContainsString('new FroalaEditor( "#content"', $html);
        self::assertStringContainsString('key : "serial"', $html);
        self::assertStringContainsString(",'image.inserted': onImageInserted", $html);
    }

    public function testRenderOptions(): void
    {
        $html = $this->render();

        self::assertStringContainsString('language : "fr",', $html);
        self::assertStringContainsString('charCounterCount : true,', $html);
        self::assertStringContainsString('fullPage : false,', $html);
        self::assertStringContainsString('heightMin : 200,', $html);
        self::assertStringContainsString('fontAwesomeTemplate : "\u003Ci\u003E",', $html);
        self::assertStringContainsString('toolbarButtons : JSON.parse( "\u005B\u0022bold\u0022,\u0022italic\u0022\u005D" ),', $html);
    }

    private function render(): string
    {
        $views = new FilesystemLoader();
        $views->addPath(__DIR__ . '/../../src/Resources/views', 'LeaptFroalaEditor');
        $twig = new Environment(new ChainLoader([
            $views,
            // The widget_attributes block is normally provided by Symfony's form theme
            new ArrayLoader([
                'index' => '{% extends "@LeaptFroalaEditor/Form/froala_widget.html.twig" %}{% block widget_attributes %}id="{{ id }}"{% endblock %}',
            ]),
        ]), ['strict_variables' => true]);
        $twig->addExtension(new AssetExtension(new Packages(new PathPackage('/', new EmptyVersionStrategy()))));

        return $twig->render('index', [
            'id'                        => 'content',
            'value'                     => '<p>Hello</p>',
            'froala_includeFontAwesome' => true,
            'froala_includeCodeMirror'  => true,
            'froala_includeCSS'         => true,
            'froala_includeJS'          => true,
            'froala_basePath'           => 'froala/',
            'froala_customJS'           => 'custom.js',
            'froala_serialNumber'       => 'serial',
            'froala_arrPluginCSS'       => ['plugins/table'],
            'froala_arrPluginJS'        => ['plugins/table'],
            'froala_events'             => ['image.inserted' => 'onImageInserted'],
            'froala_arrOption'          => [
                'language'            => 'fr',
                'theme'               => 'dark',
                'charCounterCount'    => true,
                'fullPage'            => false,
                'heightMin'           => 200,
                'fontAwesomeTemplate' => '<i>',
                'toolbarButtons'      => ['bold', 'italic'],
            ],
        ]);
    }
}

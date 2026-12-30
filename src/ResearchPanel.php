<?php

declare(strict_types=1);

namespace automatio\yii2;

use Yii;
use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\i18n\PhpMessageSource;

/**
 * The research panel: `<?= ResearchPanel::widget(['url' => ['research/desk'], 'draft' => true]) ?>`
 */
class ResearchPanel extends Widget
{
    /** @var string|array The address of the DeskAction. */
    public $url;

    /** @var bool Whether to show "Save as draft". The DeskAction needs `saveDraft` then. */
    public $draft = false;

    /** @var array<string, string> Texts of the panel that replace the ones of the extension. */
    public $labels = [];

    public function run(): string
    {
        if ($this->url === null) {
            throw new InvalidConfigException('Set "url" of the research panel to the address of the DeskAction.');
        }
        PanelAsset::register($this->getView());
        $request = Yii::$app->getRequest();
        return Html::tag('div', '', [
            'id' => $this->getId(),
            'data' => [
                'automatio-desk' => true,
                'url' => Url::to($this->url),
                'draft' => $this->draft ? '1' : null,
                'fields' => [$request->csrfParam => $request->getCsrfToken()],
                'labels' => $this->labels + self::texts(),
            ],
        ]);
    }

    /** @param array<string, string> $params */
    public static function t(string $message, array $params = []): string
    {
        $i18n = Yii::$app->getI18n();
        if (!isset($i18n->translations['automatio'])) {
            $i18n->translations['automatio'] = ['class' => PhpMessageSource::class, 'sourceLanguage' => 'en-US', 'basePath' => __DIR__ . '/messages'];
        }
        return Yii::t('automatio', $message, $params);
    }

    /** @return array<string, string> */
    private static function texts(): array
    {
        return [
            'research' => self::t('Research a question'),
            'draft' => self::t('Write a draft'),
            'check' => self::t('Check a text'),
            'read' => self::t('Read a page'),
            'researchHint' => self::t('What do you want to know? Name everything the agent needs, it does not see your site.'),
            'draftHint' => self::t('What should the article be about, and for whom?'),
            'checkHint' => self::t('Paste the text whose statements should be checked.'),
            'start' => self::t('Start'),
            'working' => self::t('The agent is working. This can take a few minutes. You can leave this page and come back.'),
            'starting' => self::t('Starting'),
            'reading' => self::t('Reading the page'),
            'lost' => self::t('The connection was lost. The task keeps running.'),
            'again' => self::t('Try again'),
            'copy' => self::t('Copy'),
            'copied' => self::t('Copied'),
            'save' => self::t('Save as draft'),
            'saving' => self::t('Saving'),
            'open' => self::t('Open the draft'),
            'fresh' => self::t('New question'),
            'credits' => self::t('credits spent'),
            'note' => self::t('An AI wrote this. Check the sources before you publish it.'),
        ];
    }
}

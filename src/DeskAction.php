<?php

declare(strict_types=1);

namespace automatio\yii2;

use Automatio\Desk;
use Yii;
use yii\base\Action;
use yii\di\Instance;
use yii\web\ForbiddenHttpException;
use yii\web\MethodNotAllowedHttpException;
use yii\web\Response;

/**
 * Answers the research panel. The browser asks again every few seconds, no request waits for a task.
 *
 * Put it into a controller whose access rules let only the right people in: each use spends credits.
 *
 * ```php
 * public function actions()
 * {
 *     return ['desk' => ['class' => automatio\yii2\DeskAction::class]];
 * }
 * ```
 */
class DeskAction extends Action
{
    /** @var string|array|Automatio */
    public $automatio = 'automatio';

    /**
     * @var callable|null Saves an answer: function (string $title, string $html, string $markdown): ?string.
     *                    It returns the address where the draft is edited.
     */
    public $saveDraft;

    public function init(): void
    {
        parent::init();
        $this->automatio = Instance::ensure($this->automatio, Automatio::class);
    }

    public function run(): Response
    {
        $request = Yii::$app->getRequest();
        $user = Yii::$app->getUser();
        if (!$request->getIsPost()) {
            throw new MethodNotAllowedHttpException('Only POST is allowed here.');
        }
        if ($user->getIsGuest()) {
            throw new ForbiddenHttpException('Sign in first.');
        }
        if (!$this->automatio->hasKey()) {
            return $this->controller->asJson(['ok' => false, 'again' => false, 'message' => ResearchPanel::t('No Automatio API key is set.')]);
        }

        $save = $this->saveDraft;
        $desk = new Desk(
            $this->automatio->getClient(),
            (string) $this->automatio->apiKey,
            (string) $user->getId(),
            $save === null ? null : static function (string $title, string $html, string $markdown) use ($save): array {
                return ['url' => (string) $save($title, $html, $markdown), 'message' => ResearchPanel::t('Saved as a draft.')];
            }
        );
        return $this->controller->asJson($desk->handle((array) $request->post()));
    }
}

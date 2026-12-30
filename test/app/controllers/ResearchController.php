<?php

declare(strict_types=1);

namespace app\controllers;

use automatio\yii2\DeskAction;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\Url;
use yii\web\Controller;

class ResearchController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [[
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => static fn (): bool => Yii::$app->user->identity->username === 'admin',
                ]],
            ],
        ];
    }

    public function actions(): array
    {
        return [
            'desk' => [
                'class' => DeskAction::class,
                'saveDraft' => static function (string $title, string $html, string $markdown): string {
                    file_put_contents(Yii::getAlias('@runtime/draft.json'), json_encode([$title, $html]));
                    return Url::to(['research/draft']);
                },
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index');
    }

    public function actionDraft(): string
    {
        [$title, $html] = json_decode((string) file_get_contents(Yii::getAlias('@runtime/draft.json')), true);
        return $this->render('draft', ['title' => $title, 'html' => $html]);
    }
}

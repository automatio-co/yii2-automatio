# Automatio for Yii 2

Research on the web inside your Yii 2 application. The extension adds:

- **A research panel for your backend.** People ask the [Automatio](https://automatio.ai) agent to research a question, write a draft, check the statements of a text, or read one public page. The answer comes with its sources, and one click saves it as a draft in your own model.
- **An application component** with the whole agent API, for your console commands and queue jobs.

It needs an API key of an Automatio account; each use spends credits of that account. English and German.

![The research panel](https://raw.githubusercontent.com/automatio-co/yii2-automatio/main/docs/panel.png)

## Install

```bash
composer require automatio/yii2-automatio
```

Make an API key at [automatio.ai/integrations](https://automatio.ai/integrations?tab=api-keys), switch on agent runs for it and give it a credit limit. New accounts start with 1,000 free credits, without a card. Keep the key in the environment, not in the config file:

```php
'components' => [
    'automatio' => [
        'class' => automatio\yii2\Automatio::class,
        'apiKey' => getenv('AUTOMATIO_API_KEY'),
    ],
],
```

Tested in a browser with the basic application of Yii 2 on PHP 8.4 and 8.1.

## The panel

One action answers the panel, one widget shows it.

```php
use automatio\yii2\DeskAction;
use yii\filters\AccessControl;

class ResearchController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [['allow' => true, 'roles' => ['editor']]],
            ],
        ];
    }

    public function actions()
    {
        return [
            'desk' => [
                'class' => DeskAction::class,
                'saveDraft' => function (string $title, string $html, string $markdown): string {
                    $post = new Post(['title' => $title, 'body' => $html, 'published' => false]);
                    $post->save();

                    return Url::to(['post/update', 'id' => $post->id]);
                },
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index');
    }
}
```

```php
<?= automatio\yii2\ResearchPanel::widget(['url' => ['research/desk'], 'draft' => true]) ?>
```

- **The access rules are yours.** Everybody who may call the action spends credits of your account, so name a role. Guests are always refused.
- `saveDraft` is optional. It saves the answer and returns the address where it is edited. The HTML is escaped, and scripts and images in an answer are removed. Leave out `draft` in the widget when you do not use it.
- A task takes from ten seconds to several minutes. The browser asks for the result every few seconds, so no request waits, and people can leave the page and come back. A person can read only the tasks they started.

## From your own code

```php
$answer = Yii::$app->automatio->run('What does Example GmbH in Graz make, and who buys it? Name your sources.');
echo $answer->result;          // Markdown
echo $answer->creditsSpent;

$results = Yii::$app->automatio->search('heat pump grants Austria');
$page = Yii::$app->automatio->readPage('https://example.com');
```

`run()` waits until the task ends, so call it in a console command or a job of `yii2-queue`, not in a web request. All methods of the [PHP client](https://github.com/automatio-co/automatio-php) work on the component.

## What is sent where

Only the text of the form goes to automatio.ai, nothing else from your application. See the [privacy policy](https://automatio.ai/privacy). An AI writes the answers. Check the sources before you use them.

MIT licence. Questions: support@automatio.ai

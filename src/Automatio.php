<?php

declare(strict_types=1);

namespace automatio\yii2;

use Automatio\Client;
use Automatio\Task;
use yii\base\Component;
use yii\base\InvalidConfigException;

/**
 * The Automatio API as an application component.
 *
 * ```php
 * 'components' => [
 *     'automatio' => [
 *         'class' => automatio\yii2\Automatio::class,
 *         'apiKey' => getenv('AUTOMATIO_API_KEY'),
 *     ],
 * ],
 * ```
 *
 * Every method of the PHP client works on the component, for example `Yii::$app->automatio->search('heat pumps')`.
 *
 * @mixin Client
 */
class Automatio extends Component
{
    /** @var string|false|null An API key of your Automatio account. */
    public $apiKey;

    /** @var callable|null Sends the requests instead of cURL. See the constructor of Automatio\Client. */
    public $transport;

    /** @var Client|null */
    private $client;

    public function hasKey(): bool
    {
        return is_string($this->apiKey) && trim($this->apiKey) !== '';
    }

    public function getClient(): Client
    {
        if ($this->client === null) {
            if (!$this->hasKey()) {
                throw new InvalidConfigException('Set "apiKey" of the component ' . static::class . '.');
            }
            $this->client = new Client((string) $this->apiKey, $this->transport, 'yii2/' . \Yii::getVersion());
        }
        return $this->client;
    }

    /** Runs a goal and waits for the answer. For a console command or a queue job, not for a web request. */
    public function run(string $goal, int $maxSeconds = 600): Task
    {
        return $this->getClient()->runTask($goal, $maxSeconds);
    }

    public function __call($name, $params)
    {
        if (in_array($name, get_class_methods(Client::class), true)) {
            return $this->getClient()->$name(...$params);
        }
        return parent::__call($name, $params);
    }
}

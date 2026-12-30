<?php

declare(strict_types=1);

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

class ResearchController extends Controller
{
    public function actionRun(string $goal): int
    {
        $this->stdout(Yii::$app->automatio->run($goal)->result . "\n");
        $this->stdout(count(Yii::$app->automatio->search('heat pumps')) . " results\n");
        return ExitCode::OK;
    }
}

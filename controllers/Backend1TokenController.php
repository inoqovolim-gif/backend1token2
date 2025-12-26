<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\UnauthorizedHttpException;

class Backend1TokenController extends Controller
{
    public $enableCsrfValidation = false;

    protected function checkToken()
    {
        $authHeader = Yii::$app->request->headers->get('Authorization');
        if ($authHeader !== 'Bearer my-secret-token') {
            throw new UnauthorizedHttpException('Invalid or missing token');
        }
    }

    public function actionMultiply()
    {
        $this->checkToken();

        $a = Yii::$app->request->get('a');
        $b = Yii::$app->request->get('b');

        if ($a === null || $b === null) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'a va b parametrlari majburiy'];
        }

        return [
            'a' => (float)$a,
            'b' => (float)$b,
            'result' => $a * $b
        ];
    }
}

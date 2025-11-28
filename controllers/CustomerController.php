<?php

namespace app\controllers;  // Namespace dos controllers.

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\Customer;

/**
 * CustomerController gerencia a listagem de customers e suas pessoas.
 */
class CustomerController extends Controller
{
    /**
     * Define os behaviors (controle de acesso).
     *
     * @return array Configuração dos behaviours.
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only'  => ['index'],       // Controlamos apenas a listagem.
                'rules' => [
                    [
                        'actions' => ['index'],
                        'allow'   => true,
                        'roles'   => ['@'], // Apenas usuários logados podem ver a lista.
                    ],
                ],
            ],
        ];
    }

    /**
     * Lista todos os customers e as pessoas ligadas a eles.
     *
     * @return string HTML da view 'index'.
     */
    public function actionIndex()
    {
        // Busca todos os customers com seus vínculos e pessoas de forma eager (with).
        // - 'customerPersons' traz as linhas da tabela de junção.
        // - 'customerPersons.person' traz os dados da pessoa ligada.
        // Conteúdo de retorno: array de objetos Customer.
        $customers = Customer::find()
            ->with(['customerPersons.person'])
            ->all();

        // Renderiza a view 'index', passando a lista de customers.
        // Conteúdo de retorno: string com HTML resultante.
        return $this->render('index', [
            'customers' => $customers,
        ]);
    }
}
<?php

namespace app\controllers;  
// Define o namespace onde este controller se encontra.
// Não retorna nada — apenas organiza a estrutura da aplicação.

use Yii;                           // Classe principal do framework Yii (facade). Não retorna nada.
use yii\web\Controller;            // Classe base para controllers web. Não retorna nada.
use yii\filters\AccessControl;     // Filtro de acesso. Não retorna nada.
use yii\filters\VerbFilter;        // Filtro para restringir verbos HTTP. Não retorna nada.
use app\models\Product;            // Importa o modelo Product (ActiveRecord). Não retorna nada.


/**
 * ProductController gerencia as operações relacionadas aos produtos:
 * - Exibir formulário de criação
 * - Salvar produto com geração automática de código
 */
class ProductController extends Controller
{
    /**
     * Define os filtros (behaviors) aplicados ao controller.
     * 
     * @return array Configuração dos behaviors (acesso e verbos HTTP).
     */
    public function behaviors()
    {
        return [

            // Filtro de controle de acesso — garante que somente usuários logados podem acessar "create"
            'access' => [
                'class' => AccessControl::class,
                'only' => ['create'],   // Aplica apenas à actionCreate
                'rules' => [
                    [
                        'actions' => ['create'], // Action protegida
                        'allow' => true,         // Permite acesso
                        'roles' => ['@'],        // '@' = usuário logado
                    ],
                ],
            ],

            // Filtro de verbos (não essencial agora, mas bom deixar pronto)
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    // Exemplo: 'delete' => ['post']
                ],
            ],
        ];
    }

    /**
     * Action responsável por exibir e processar o formulário de criação de produto.
     *
     * Se GET: exibe o formulário
     * Se POST + validação OK: cria o produto e volta para a mesma página
     *
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        // Cria uma instância do modelo Product (ActiveRecord).
        // Conteúdo de retorno: objeto Product (ainda não salvo).
        $model = new Product();

        // Tenta carregar os dados POST e salvar o produto.
        // $model->load(...) → retorna true se dados do formulário foram carregados.
        // $model->save() → valida e salva no banco, retornando true em caso de sucesso.
        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            // Define uma mensagem de sucesso (flash), exibida na view após salvar.
            // Retorno: void.
            Yii::$app->session->setFlash('success', 'Product created successfully.');

            // Redireciona de volta para a própria página "create".
            // Retorno: objeto \yii\web\Response configurado para redirect.
            return $this->redirect(['create']);
        }

        // Se GET ou se validação falhou → exibe o formulário.
        // Retorno: string contendo o HTML renderizado.
        return $this->render('create', [
            'model' => $model, // Passa o modelo para a view
        ]);
    }
}

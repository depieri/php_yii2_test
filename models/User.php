<?php

namespace app\models;

// Importa a classe ActiveRecord do Yii, que representa uma linha de uma tabela no banco.
// Conteúdo de retorno: nenhuma (é apenas um use/import de namespace).
use yii\db\ActiveRecord;

// Importa a interface IdentityInterface, usada pelo componente de autenticação do Yii.
// Conteúdo de retorno: nenhuma (apenas importação de nome).
use yii\web\IdentityInterface;

/**
 * Classe User que representa a tabela "user" do banco de dados.
 * Ela estende ActiveRecord (ORM) e implementa IdentityInterface para integração com o sistema de login do Yii.
 */
class User extends ActiveRecord implements IdentityInterface
{
    // Constante que representa um usuário deletado/inativo.
    // Conteúdo de retorno: string 'Deleted'.
    const STATUS_DELETED = 'Deleted';

    // Constante que representa um usuário ativo.
    // No banco (database-test.sql), o campo status é VARCHAR e usa o texto 'Active'.
    // Conteúdo de retorno: string 'Active'.
    const STATUS_ACTIVE = 'Active';

    /**
     * Retorna o nome da tabela associada a este ActiveRecord.
     *
     * @return string nome da tabela no banco.
     */
    public static function tableName()
    {
        // 'user' é o nome da tabela dentro do schema default_schema (configurado em config/db.php).
        // Conteúdo de retorno: string 'user'.
        return 'user';
    }

    /**
     * Localiza uma identidade (usuário) pelo ID.
     *
     * Este método é usado pelo Yii para recuperar o usuário logado a partir do ID
     * armazenado na sessão.
     *
     * @param int|string $id ID do usuário.
     * @return static|null instância de User ativa ou null se não encontrar.
     */
    public static function findIdentity($id)
    {
        // static::findOne() executa SELECT * FROM user WHERE id = :id AND status = 'Active' LIMIT 1.
        // Conteúdo de retorno:
        // - instância de User (ActiveRecord) se encontrar
        // - null se não houver registro.
        return static::findOne([
            'id' => $id,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * Localiza uma identidade pelo token de acesso.
     * Não vamos utilizar nesta aplicação, então podemos retornar null
     * ou implementar conforme necessidade futura.
     *
     * @param string $token token de acesso.
     * @param string|null $type tipo de token (não usado aqui).
     * @return static|null sempre null (não utilizamos access token).
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        // Como nossa tabela user não possui campo access_token definido para esta prova,
        // simplesmente retornamos null.
        // Conteúdo de retorno: null.
        return null;
    }

    /**
     * Localiza usuário pelo username.
     *
     * Usado na tela de login para encontrar o usuário a partir do nome digitado.
     *
     * @param string $username
     * @return static|null instância de User ativa ou null se não encontrar.
     */
    public static function findByUsername($username)
    {
        // static::findOne() executa SELECT * FROM user WHERE username = :username AND status = 'Active' LIMIT 1.
        // Conteúdo de retorno:
        // - instância de User (ActiveRecord) se encontrar
        // - null se não houver registro.
        return static::findOne([
            'username' => $username,
            'status'   => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * Retorna o ID do usuário.
     *
     * @return int|string ID do usuário atual.
     */
    public function getId()
    {
        // $this->id é o valor da coluna "id" da linha atual da tabela user.
        // Conteúdo de retorno: inteiro (ID do usuário).
        return $this->id;
    }

    /**
     * Retorna a chave de autenticação (auth_key) do usuário.
     *
     * Usada pelo Yii para validar cookies de "remember me".
     *
     * @return string|null auth_key do usuário.
     */
    public function getAuthKey()
    {
        // $this->auth_key representa a coluna "auth_key" da tabela user.
        // Conteúdo de retorno: string com a auth_key ou null se não existir.
        return $this->auth_key;
    }

    /**
     * Valida a authKey recebida.
     *
     * @param string $authKey chave de autenticação recebida.
     * @return bool true se a chave for igual à armazenada, false caso contrário.
     */
    public function validateAuthKey($authKey)
    {
        // Compara a authKey recebida com a auth_key do objeto atual.
        // Conteúdo de retorno: boolean (true se iguais, false se diferentes).
        return $this->auth_key === $authKey;
    }

    /**
     * Valida a senha enviada no formulário de login.
     *
     * @param string $password senha em texto digitada pelo usuário.
     * @return bool true se a senha for válida, false caso contrário.
     */
    public function validatePassword($password)
    {
        // Usa o componente de segurança do Yii para comparar a senha em texto
        // com o hash armazenado na coluna "password_hash".
        // Conteúdo de retorno: boolean (true se o hash confere, false caso contrário).
        return \Yii::$app->security->validatePassword($password, $this->password_hash);
    }
}

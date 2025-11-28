<?php

namespace app\models; // Organiza o modelo dentro do namespace de models.

use yii\db\ActiveRecord; // Classe base para ActiveRecord (mapeia tabela do banco).
use DateTime;            // Usado para calcular idade a partir da birthdate.

/**
 * Modelo Customer (tabela 'customer').
 *
 * Campos esperados (ajuste se os nomes no seu banco forem diferentes):
 * - id (int, PK)
 * - fullname (string)      → nome completo do cliente
 * - birthdate (date)       → data de nascimento
 * - created_at / updated_at (int) opcionais
 */
class Customer extends ActiveRecord
{
    /**
     * Define o nome da tabela no banco de dados.
     *
     * @return string Nome da tabela ('customer').
     */
    public static function tableName()
    {
        // Conteúdo de retorno: string com o nome da tabela.
        return 'customer';
    }

    /**
     * Regras de validação básicas.
     *
     * @return array Lista de regras para atributos do modelo.
     */
    public function rules()
    {
        // Conteúdo de retorno: array de arrays com as regras.
        return [
            [['fullname', 'birthdate'], 'required'],      // fullname e birthdate são obrigatórios.
            ['fullname', 'string', 'max' => 255],         // Limita o tamanho do nome.
            ['birthdate', 'date', 'format' => 'php:Y-m-d'], // birthdate deve estar em formato de data.
        ];
    }

    /**
     * Rótulos amigáveis para os atributos.
     *
     * @return array Array associativo atributo => label.
     */
    public function attributeLabels()
    {
        // Conteúdo de retorno: array de labels.
        return [
            'id'        => 'ID',
            'fullname'  => 'Full Name',
            'birthdate' => 'Birthdate',
        ];
    }

    /**
     * Relação com a tabela de junção customer_person.
     *
     * @return \yii\db\ActiveQuery
     *         Query que retorna vários CustomerPerson relacionados.
     */
    public function getCustomerPersons()
    {
        // hasMany → um customer tem muitos registros em customer_person.
        // Conteúdo de retorno: objeto ActiveQuery.
        return $this->hasMany(CustomerPerson::class, ['customer_id' => 'id']);
    }

    /**
     * Relação com Person através da tabela de junção.
     *
     * @return \yii\db\ActiveQuery
     *         Query que retorna vários Person relacionados a este customer.
     */
    public function getPersons()
    {
        // via() → usa a relação getCustomerPersons() como ponte.
        // Conteúdo de retorno: objeto ActiveQuery.
        return $this->hasMany(Person::class, ['id' => 'person_id'])
            ->via('customerPersons');
    }

    /**
     * Calcula a idade do customer com base em birthdate.
     *
     * @return int|null Idade em anos ou null se não tiver birthdate.
     */
    public function getAge()
    {
        // Se birthdate estiver vazio, não há como calcular.
        if (empty($this->birthdate)) {
            return null;
        }

        // Cria um objeto DateTime a partir da data de nascimento.
        $birth = new DateTime($this->birthdate);

        // Data atual.
        $today = new DateTime('today');

        // Calcula a diferença (intervalo) entre hoje e a birthdate.
        $diff = $today->diff($birth);

        // $diff->y contém a diferença em anos.
        // Conteúdo de retorno: inteiro com a idade.
        return $diff->y;
    }
    // Caminho: models/Customer.php

    public function afterSave($insert, $changedAttributes)
    {
        Yii::$app->cache->delete('customer_list_with_persons');
        return parent::afterSave($insert, $changedAttributes);
    }

    public function afterDelete()
    {
        Yii::$app->cache->delete('customer_list_with_persons');
        return parent::afterDelete();
    }
}

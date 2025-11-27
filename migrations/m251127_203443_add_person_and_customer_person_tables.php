<?php

use yii\db\Migration; // Classe base das migrations. Não retorna nada.

/**
 * Cria as tabelas 'person' e 'customer_person' para o relacionamento N:N.
 */
class m251127_203443_add_person_and_customer_person_tables extends Migration
{
    /**
     * Aplica a migration.
     *
     * @return void
     */
    public function safeUp()
    {
        // Cria a tabela 'person'.
        // Conteúdo de retorno: void (apenas executa a DDL).
        $this->createTable('{{%person}}', [
            // Chave primária auto-incremento.
            'id'         => $this->primaryKey(),

            // first_name obrigatório (campo pedido no exercício).
            'first_name' => $this->string(145)->notNull(),

            // birthdate obrigatório (campo pedido no exercício).
            'birthdate'  => $this->date()->notNull(),

            // gender opcional, só pra enriquecer o modelo.
            'gender'     => $this->string(1),

            // created_at e updated_at opcionais (timestamps Unix).
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // Cria a tabela de junção 'customer_person' (N:N entre customer e person).
        $this->createTable('{{%customer_person}}', [
            'id'           => $this->primaryKey(),          // PK da tabela de junção.

            // FK obrigatória para customer.id.
            'customer_id'  => $this->integer()->notNull(),

            // FK obrigatória para person.id.
            'person_id'    => $this->integer()->notNull(),

            // relationship obrigatório (campo pedido no exercício: Filho, Sócio, etc.).
            'relationship' => $this->string(145)->notNull(),

            // Timestamps opcionais.
            'created_at'   => $this->integer(),
            'updated_at'   => $this->integer(),
        ]);

        // FK: customer_person.customer_id -> customer.id
        // Conteúdo de retorno: void (registra a constraint no banco).
        $this->addForeignKey(
            'fk_cp_customer',              // Nome da FK.
            '{{%customer_person}}',        // Tabela filha (de onde sai a FK).
            'customer_id',                 // Coluna filha.
            '{{%customer}}',               // Tabela pai (de destino).
            'id',                          // Coluna pai.
            'CASCADE',                     // Ao deletar um customer, apaga vínculos.
            'RESTRICT'                     // Ao atualizar PK, restringe (padrão OK).
        );

        // FK: customer_person.person_id -> person.id
        $this->addForeignKey(
            'fk_cp_person',
            '{{%customer_person}}',
            'person_id',
            '{{%person}}',
            'id',
            'CASCADE',
            'RESTRICT'
        );

        // Índice único para evitar a mesma person duas vezes no mesmo customer.
        // Conteúdo de retorno: void.
        $this->createIndex(
            'idx_cp_customer_person_unique',   // Nome do índice.
            '{{%customer_person}}',            // Tabela alvo.
            ['customer_id', 'person_id'],      // Colunas do índice.
            true                               // true = UNIQUE.
        );
    }

    /**
     * Reverte a migration.
     *
     * @return void
     */
    public function safeDown()
    {
        // Remove as FKs primeiro (ordem inversa da criação).
        $this->dropForeignKey('fk_cp_customer', '{{%customer_person}}');
        $this->dropForeignKey('fk_cp_person', '{{%customer_person}}');

        // Depois remove a tabela de junção.
        $this->dropTable('{{%customer_person}}');

        // E por último remove 'person'.
        $this->dropTable('{{%person}}');
    }
}
<?php

use yii\db\Migration;

class m251127_151419_add_code_and_price_to_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Adiciona a coluna "code" na tabela product.
        // Tipo: string(10) deve ser suficiente para códigos como 010004.
        // Conteúdo de retorno: void (o método não retorna valor).
        $this->addColumn(
            'product',          // Nome da tabela
            'code',             // Nome da nova coluna
            $this->string(10)   // Tipo da coluna (VARCHAR(10))
                 ->notNull()    // Não permite valores nulos
                 ->unique()     // Cada código deve ser único
                 ->comment('Generated product code')
        );
    
        // Adiciona a coluna "price" na tabela product.
        // Tipo: decimal(10,2) para representar valores monetários.
        $this->addColumn(
            'product',
            'price',
            $this->decimal(10, 2)  // Número com até 10 dígitos e 2 casas decimais
                 ->notNull()       // Obrigatório
                 ->comment('Product price')
        );
    }
    
    public function safeDown()
    {
        // Remove a coluna "price" da tabela product.
        // Conteúdo de retorno: void.
        $this->dropColumn('product', 'price');
    
        // Remove a coluna "code" da tabela product.
        $this->dropColumn('product', 'code');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251127_151419_add_code_and_price_to_product_table cannot be reverted.\n";

        return false;
    }
    */
}

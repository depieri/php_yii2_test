# Exercise 5 – Otimização de Performance

Para reduzir o número de consultas ao banco ao listar clientes e suas pessoas relacionadas, utilizei um cache de aplicação usando o componente nativo do Yii2 (`Yii::$app->cache`).

A lista completa de `customers` e suas `persons` relacionadas é armazenada sob a chave:

   customer_list_with_persons

## Estratégia de invalidação

A invalidação ocorre automaticamente sempre que qualquer informação relevante for alterada.  
Implementei isso sobrescrevendo os métodos `afterSave()` e `afterDelete()` nos seguintes modelos:

- `Customer`
- `Person`
- `CustomerPerson` (tabela Pivô)

Em qualquer operação de criação, atualização ou remoção, o cache é invalidado executando:

   Yii::$app->cache->delete('customer_list_with_persons');


### Dessa forma:

- se um **customer** for atualizado, o cache é removido  
- se uma **person** ligada a esse customer for alterada, o cache é removido
- Se um vínculo na tabela **customer_person** mudar (criação/edição/exclusão), o cache também é removido  

Na próxima requisição, a lista é reconstruída a partir do banco e armazenada novamente no cache,
essa abordagem reduz substancialmente o número de queries executadas e mantém os dados sempre consistentes.


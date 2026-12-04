-- Mostrar todos os clientes
select * from cliente;

-- Mostrar todos os produtos
select * from produto;

-- Mostrar somente as bebidas
select * from produto where categoria like '%Bebida%';
select * from produto where categoria = 'Bebida';

-- MOstrar produtos com preço maior que R$10,00
select nome, preco, categoria from produto where preco >= 10;

-- Organizar produtos do mais barato para o mais caro
select nome, categoria, preco from produto order by preco;

-- Mostrar clientes de Santa Rita do Passa Quatro
Select nome, cidade, telefone from Cliente where cidade like '%Santa Rita do Passa Quatro%';

-- Mostrar pedidos finalizados
select * from pedido 
where situacao = 'Finalizado';
 
-- Contar produtos por categoria
select categoria,
count(*) as quantidade_produtos
from produto
group by categoria;
 
-- Calcular preço médio por categoria
select categoria,
round(AVG(preco),2) as preco_medio
from produto
group by categoria;
 
select * from produto;
 
-- Calcular o menor e maior preco das categorias
select categoria,
min(preco) as menor_preco,
max(preco) as  maior_preco
from produto
group by categoria;
 
-- Contar clientes por cidade
select cidade, count(*) as quantidade_clientes 
from cliente 
group by cidade;
 
-- Contar pedidos por situação
select situacao,
count(*) from pedido
group by situacao;
 
-- Calcular o faturamento por dia
select
date(data_pedido) as dia, 
count(*) as quantidade_pedidos,
sum(valor_total) as faturamento
from pedido
where situacao = 'finalizada'
group by date(data_pedido)
order by dia;
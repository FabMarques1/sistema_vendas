DELIMITER //

CREATE FUNCTION fn_estado_estoque(p_estoque SMALLINT)
RETURNS VARCHAR(13)
DETERMINISTIC
BEGIN
	DECLARE estado VARCHAR(13);
	SET estado = CASE
		WHEN estoque = 0 THEN 'Estoque baixo'
		WHEN estoque <= 30 THEN 'Estoque médio'
		ELSE 'Estoque alto'
	END;
    
    RETURN estado;
END //

CREATE FUNCTION fn_simular_desconto(p_preco DECIMAL(10, 2), p_desconto DECIMAL(5, 2))
RETURNS DECIMAL(10, 2)
DETERMINISTIC
BEGIN
	DECLARE desconto DECIMAL(10, 2);
    IF p_desconto <= 1 AND p_desconto > 0 THEN
		SET desconto = p_preco - (p_preco * p_desconto);
	ELSE
		SET desconto = 0;
	END IF;
    
    RETURN desconto;
END //

DELIMITER ;
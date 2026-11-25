DELIMITER //

CREATE FUNCTION fn_estado_estoque(estoque SMALLINT)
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

DELIMITER ;

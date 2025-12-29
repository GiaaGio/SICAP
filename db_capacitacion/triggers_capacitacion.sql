/*------CURSO-----*/
DELIMITER $$

CREATE TRIGGER trg_curso_insert
AFTER INSERT ON curso
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_cap
    (tabla_afectada, id_registro_afectado, accion, fecha_accion, id_user, descripcion)
    VALUES
    ('curso', NEW.id, 'insert', NOW(), COALESCE(@USER_APP, 0),
     CONCAT('Curso creado: ', NEW.nom_curso));
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER trg_curso_update
AFTER UPDATE ON curso
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_cap
    (tabla_afectada, id_registro_afectado, accion, fecha_accion, id_user, descripcion)
    VALUES
    ('curso', NEW.id, 'update', NOW(), COALESCE(@USER_APP, 0),
     CONCAT('Curso actualizado: ', NEW.nom_curso));
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER trg_curso_delete
AFTER DELETE ON curso
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_cap
    (tabla_afectada, id_registro_afectado, accion, fecha_accion, id_user, descripcion)
    VALUES
    ('curso', OLD.id, 'delete', NOW(), COALESCE(@USER_APP, 0),
     CONCAT('Curso eliminado: ', OLD.nom_curso));
END$$

DELIMITER ;

/*------INSCRIPCIÓN-----*/
DELIMITER $$

CREATE TRIGGER trg_inscripcion_insert
AFTER INSERT ON inscripcion
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_cap
    (tabla_afectada, id_registro_afectado, accion, fecha_accion, id_user, descripcion, tipo)
    VALUES
    ('inscripcion', NEW.id, 'insert', NOW(), COALESCE(@USER_APP, 0),
     CONCAT('Nueva inscripción DNI: ', NEW.dni_ins), 2);
END$$

DELIMITER ;


DELIMITER $$

CREATE TRIGGER trg_inscripcion_update
AFTER UPDATE ON inscripcion
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_cap
    (tabla_afectada, id_registro_afectado, accion, fecha_accion, id_user, descripcion, tipo)
    VALUES
    ('inscripcion', NEW.id, 'update', NOW(), COALESCE(@USER_APP, 0),
     CONCAT('Actualización inscripción DNI: ', NEW.dni_ins), 2);
END$$

DELIMITER ;


DELIMITER $$

CREATE TRIGGER trg_inscripcion_delete
AFTER DELETE ON inscripcion
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_cap
    (tabla_afectada, id_registro_afectado, accion, fecha_accion, id_user, descripcion, tipo)
    VALUES
    ('inscripcion', OLD.id, 'delete', NOW(), COALESCE(@USER_APP, 0),
     CONCAT('Inscripción eliminada DNI: ', OLD.dni_ins), 2);
END$$

DELIMITER ;

/*------PAGO-----*/
DELIMITER $$

CREATE TRIGGER trg_pago_insert
AFTER INSERT ON pago_cap
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_cap
    (tabla_afectada, id_registro_afectado, accion, fecha_accion, id_user, descripcion, tipo)
    VALUES
    ('pago_cap', NEW.id, 'insert', NOW(), COALESCE(@USER_APP, 0),
     CONCAT('Pago registrado: S/ ', NEW.monto_pago), 3);
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER trg_pago_update
AFTER UPDATE ON pago_cap
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_cap
    (tabla_afectada, id_registro_afectado, accion, fecha_accion, id_user, descripcion, tipo)
    VALUES
    ('pago_cap', NEW.id, 'update', NOW(), COALESCE(@USER_APP, 0),
     CONCAT('Pago actualizado: S/ ', NEW.monto_pago), 3);
END$$

DELIMITER ;



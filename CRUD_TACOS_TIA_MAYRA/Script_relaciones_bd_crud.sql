USE bd_crud;

ALTER TABLE t_productos
ADD CONSTRAINT fk_productos_proveedores
FOREIGN KEY (id_proveedor) REFERENCES t_proveedores(id_proveedor);

ALTER TABLE t_inventario
ADD CONSTRAINT fk_inventario_producto
FOREIGN KEY (id_producto) REFERENCES t_productos(id_producto);

ALTER TABLE t_proveedores
ADD COLUMN id_empleado INT;

ALTER TABLE t_proveedores
ADD CONSTRAINT fk_proveedor_empleado
FOREIGN KEY (id_empleado) REFERENCES t_empleados(id_empleado);

ALTER TABLE t_metodos_pago
ADD COLUMN id_empleado INT;

ALTER TABLE t_metodos_pago
ADD CONSTRAINT fk_metodo_empleado
FOREIGN KEY (id_empleado) REFERENCES t_empleados(id_empleado);

-- Optional sample data for cardio — NOT loaded automatically.
-- Load manually if wanted:  mysql -uroot cardio < runtime/seed.sql
INSERT INTO units (units) VALUES ('Nos'),('Kg'),('Gram'),('Meter'),('Box'),('Piece');
INSERT INTO vat (vat) VALUES ('0'),('5'),('12'),('18'),('28');
INSERT INTO stock (products, qty) VALUES ('Basmati Rice 50kg',200),('Sugar 1kg',500),('Sunflower Oil 1L',350),('Toor Dal 1kg',180),('Wheat Flour 5kg',220);
INSERT INTO customers (customer_name, customer_address) VALUES ('Ramesh Traders','12-3-45 Main Road, Nellore, AP 524001'),('Sri Lakshmi Stores','45 Gandhi Nagar, Tirupati, AP 517501'),('Venkateswara Agencies','78 Port Road, Nellore, AP 524001');

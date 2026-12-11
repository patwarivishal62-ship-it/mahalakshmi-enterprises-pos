CREATE DATABASE IF NOT EXISTS cardio; USE cardio;
CREATE TABLE customers (id INT AUTO_INCREMENT PRIMARY KEY, customer_name VARCHAR(255), customer_address TEXT);
CREATE TABLE stock (id INT AUTO_INCREMENT PRIMARY KEY, products VARCHAR(255), qty INT);
CREATE TABLE units (id INT AUTO_INCREMENT PRIMARY KEY, units VARCHAR(255));
CREATE TABLE vat (id INT AUTO_INCREMENT PRIMARY KEY, vat VARCHAR(255));
CREATE TABLE dc (
 id INT AUTO_INCREMENT PRIMARY KEY,
 dc_no VARCHAR(255), `date` VARCHAR(255), party_name VARCHAR(255), party_address TEXT,
 your_order_no VARCHAR(255), order_date VARCHAR(255), dcshiping VARCHAR(255),
 prod_1 VARCHAR(255), prod_2 VARCHAR(255), prod_3 VARCHAR(255), prod_4 VARCHAR(255), prod_5 VARCHAR(255),
 prod_6 VARCHAR(255), prod_7 VARCHAR(255), prod_8 VARCHAR(255), prod_9 VARCHAR(255), prod_10 VARCHAR(255),
 prod_1_qty VARCHAR(255), prod_2_qty VARCHAR(255), prod_3_qty VARCHAR(255), prod_4_qty VARCHAR(255), prod_5_qty VARCHAR(255),
 prod_6_qty VARCHAR(255), prod_7_qty VARCHAR(255), prod_8_qty VARCHAR(255), prod_9_qty VARCHAR(255), prod_10_qty VARCHAR(255),
 prod_1_utp VARCHAR(255), prod_2_utp VARCHAR(255), prod_3_utp VARCHAR(255), prod_4_utp VARCHAR(255), prod_5_utp VARCHAR(255),
 prod_6_utp VARCHAR(255), prod_7_utp VARCHAR(255), prod_8_utp VARCHAR(255), prod_9_utp VARCHAR(255), prod_10_utp VARCHAR(255),
 Site VARCHAR(255), gstin_no VARCHAR(255), transporter VARCHAR(255));
CREATE TABLE purchase_invoice (
 id INT AUTO_INCREMENT PRIMARY KEY,
 seller VARCHAR(255), po_date VARCHAR(255), po_no VARCHAR(255), shipping_address TEXT,
 s1 VARCHAR(255), s2 VARCHAR(255), s3 VARCHAR(255), s4 VARCHAR(255), s5 VARCHAR(255), s6 VARCHAR(255), s7 VARCHAR(255), s8 VARCHAR(255),
 prod_1 VARCHAR(255), prod_2 VARCHAR(255), prod_3 VARCHAR(255), prod_4 VARCHAR(255), prod_5 VARCHAR(255), prod_6 VARCHAR(255), prod_7 VARCHAR(255), prod_8 VARCHAR(255),
 prod_1_qty VARCHAR(255), prod_2_qty VARCHAR(255), prod_3_qty VARCHAR(255), prod_4_qty VARCHAR(255), prod_5_qty VARCHAR(255), prod_6_qty VARCHAR(255), prod_7_qty VARCHAR(255), prod_8_qty VARCHAR(255),
 prod_1_unit VARCHAR(255), prod_2_unit VARCHAR(255), prod_3_unit VARCHAR(255), prod_4_unit VARCHAR(255), prod_5_unit VARCHAR(255), prod_6_unit VARCHAR(255), prod_7_unit VARCHAR(255), prod_8_unit VARCHAR(255),
 prod_1_rate VARCHAR(255), prod_2_rate VARCHAR(255), prod_3_rate VARCHAR(255), prod_4_rate VARCHAR(255), prod_5_rate VARCHAR(255), prod_6_rate VARCHAR(255), prod_7_rate VARCHAR(255), prod_8_rate VARCHAR(255),
 prod_1_total VARCHAR(255), prod_2_total VARCHAR(255), prod_3_total VARCHAR(255), prod_4_total VARCHAR(255), prod_5_total VARCHAR(255), prod_6_total VARCHAR(255), prod_7_total VARCHAR(255), prod_8_total VARCHAR(255),
 total VARCHAR(255), vat_value VARCHAR(255), vat_amt VARCHAR(255), shipping_chgs VARCHAR(255), grand_total VARCHAR(255), rupees_in_words TEXT);
CREATE TABLE tax_invoice (
 id INT AUTO_INCREMENT PRIMARY KEY,
 party_name VARCHAR(255), party_address TEXT, invoice_no VARCHAR(255), invoice_date VARCHAR(255),
 dc_no VARCHAR(255), dc_date VARCHAR(255), order_no VARCHAR(255), order_date VARCHAR(255),
 shipping TEXT, tin_no VARCHAR(255),
 prod_1 VARCHAR(255), prod_2 VARCHAR(255), prod_3 VARCHAR(255), prod_4 VARCHAR(255), prod_5 VARCHAR(255), prod_6 VARCHAR(255), prod_7 VARCHAR(255), prod_8 VARCHAR(255),
 prod_1_qty VARCHAR(255), prod_2_qty VARCHAR(255), prod_3_qty VARCHAR(255), prod_4_qty VARCHAR(255), prod_5_qty VARCHAR(255), prod_6_qty VARCHAR(255), prod_7_qty VARCHAR(255), prod_8_qty VARCHAR(255),
 prod_1_unit VARCHAR(255), prod_2_unit VARCHAR(255), prod_3_unit VARCHAR(255), prod_4_unit VARCHAR(255), prod_5_unit VARCHAR(255), prod_6_unit VARCHAR(255), prod_7_unit VARCHAR(255), prod_8_unit VARCHAR(255),
 prod_1_rate VARCHAR(255), prod_2_rate VARCHAR(255), prod_3_rate VARCHAR(255), prod_4_rate VARCHAR(255), prod_5_rate VARCHAR(255), prod_6_rate VARCHAR(255), prod_7_rate VARCHAR(255), prod_8_rate VARCHAR(255),
 prod_1_total VARCHAR(255), prod_2_total VARCHAR(255), prod_3_total VARCHAR(255), prod_4_total VARCHAR(255), prod_5_total VARCHAR(255), prod_6_total VARCHAR(255), prod_7_total VARCHAR(255), prod_8_total VARCHAR(255),
 total VARCHAR(255), vat VARCHAR(255), vat_amt VARCHAR(255), grand_total VARCHAR(255), rupees_in_words TEXT, invoice_type VARCHAR(255),
 prod_1_cgst VARCHAR(255), prod_2_cgst VARCHAR(255), prod_3_cgst VARCHAR(255), prod_4_cgst VARCHAR(255), prod_5_cgst VARCHAR(255), prod_6_cgst VARCHAR(255), prod_7_cgst VARCHAR(255), prod_8_cgst VARCHAR(255),
 prod_1_sgst VARCHAR(255), prod_2_sgst VARCHAR(255), prod_3_sgst VARCHAR(255), prod_4_sgst VARCHAR(255), prod_5_sgst VARCHAR(255), prod_6_sgst VARCHAR(255), prod_7_sgst VARCHAR(255), prod_8_sgst VARCHAR(255),
 prod_1_igst VARCHAR(255), prod_2_igst VARCHAR(255), prod_3_igst VARCHAR(255), prod_4_igst VARCHAR(255), prod_5_igst VARCHAR(255), prod_6_igst VARCHAR(255), prod_7_igst VARCHAR(255), prod_8_igst VARCHAR(255),
 prod_1_hsn VARCHAR(255), prod_2_hsn VARCHAR(255), prod_3_hsn VARCHAR(255), prod_4_hsn VARCHAR(255), prod_5_hsn VARCHAR(255), prod_6_hsn VARCHAR(255), prod_7_hsn VARCHAR(255), prod_8_hsn VARCHAR(255),
 prod_1_cgst_amt VARCHAR(255), prod_2_cgst_amt VARCHAR(255), prod_3_cgst_amt VARCHAR(255), prod_4_cgst_amt VARCHAR(255), prod_5_cgst_amt VARCHAR(255), prod_6_cgst_amt VARCHAR(255), prod_7_cgst_amt VARCHAR(255), prod_8_cgst_amt VARCHAR(255),
 prod_1_sgst_amt VARCHAR(255), prod_2_sgst_amt VARCHAR(255), prod_3_sgst_amt VARCHAR(255), prod_4_sgst_amt VARCHAR(255), prod_5_sgst_amt VARCHAR(255), prod_6_sgst_amt VARCHAR(255), prod_7_sgst_amt VARCHAR(255), prod_8_sgst_amt VARCHAR(255),
 prod_1_igst_amt VARCHAR(255), prod_2_igst_amt VARCHAR(255), prod_3_igst_amt VARCHAR(255), prod_4_igst_amt VARCHAR(255), prod_5_igst_amt VARCHAR(255), prod_6_igst_amt VARCHAR(255), prod_7_igst_amt VARCHAR(255), prod_8_igst_amt VARCHAR(255),
 cgst_total VARCHAR(255), sgst_total VARCHAR(255), igst_total VARCHAR(255),
 prod_1_gtotal VARCHAR(255), prod_2_gtotal VARCHAR(255), prod_3_gtotal VARCHAR(255), prod_4_gtotal VARCHAR(255), prod_5_gtotal VARCHAR(255), prod_6_gtotal VARCHAR(255), prod_7_gtotal VARCHAR(255), prod_8_gtotal VARCHAR(255),
 grand_grand_total VARCHAR(255), total_gst VARCHAR(255), transporter VARCHAR(255), vehicle_no VARCHAR(255), state_code VARCHAR(255));
INSERT INTO units (units) VALUES ('Nos'),('Kg'),('Gram'),('Meter'),('Box'),('Piece');
INSERT INTO vat (vat) VALUES ('0'),('5'),('12'),('18'),('28');
INSERT INTO stock (products, qty) VALUES ('Basmati Rice 50kg',200),('Sugar 1kg',500),('Sunflower Oil 1L',350),('Toor Dal 1kg',180),('Wheat Flour 5kg',220);
INSERT INTO customers (customer_name, customer_address) VALUES ('Ramesh Traders','12-3-45 Main Road, Nellore, AP 524001'),('Sri Lakshmi Stores','45 Gandhi Nagar, Tirupati, AP 517501'),('Venkateswara Agencies','78 Port Road, Nellore, AP 524001');

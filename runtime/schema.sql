CREATE DATABASE IF NOT EXISTS cardio DEFAULT CHARSET utf8; USE cardio;
CREATE TABLE IF NOT EXISTS customers (id INT AUTO_INCREMENT PRIMARY KEY, customer_name VARCHAR(255), customer_address TEXT);
CREATE TABLE IF NOT EXISTS stock (id INT AUTO_INCREMENT PRIMARY KEY, products VARCHAR(255), qty INT);
CREATE TABLE IF NOT EXISTS units (id INT AUTO_INCREMENT PRIMARY KEY, units VARCHAR(255));
CREATE TABLE IF NOT EXISTS vat (id INT AUTO_INCREMENT PRIMARY KEY, vat VARCHAR(255));
CREATE TABLE IF NOT EXISTS dc (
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
CREATE TABLE IF NOT EXISTS purchase_invoice (
 id INT AUTO_INCREMENT PRIMARY KEY,
 seller VARCHAR(255), po_date VARCHAR(255), po_no VARCHAR(255), shipping_address TEXT,
 s1 VARCHAR(255), s2 VARCHAR(255), s3 VARCHAR(255), s4 VARCHAR(255), s5 VARCHAR(255), s6 VARCHAR(255), s7 VARCHAR(255), s8 VARCHAR(255),
 prod_1 VARCHAR(255), prod_2 VARCHAR(255), prod_3 VARCHAR(255), prod_4 VARCHAR(255), prod_5 VARCHAR(255), prod_6 VARCHAR(255), prod_7 VARCHAR(255), prod_8 VARCHAR(255),
 prod_1_qty VARCHAR(255), prod_2_qty VARCHAR(255), prod_3_qty VARCHAR(255), prod_4_qty VARCHAR(255), prod_5_qty VARCHAR(255), prod_6_qty VARCHAR(255), prod_7_qty VARCHAR(255), prod_8_qty VARCHAR(255),
 prod_1_unit VARCHAR(255), prod_2_unit VARCHAR(255), prod_3_unit VARCHAR(255), prod_4_unit VARCHAR(255), prod_5_unit VARCHAR(255), prod_6_unit VARCHAR(255), prod_7_unit VARCHAR(255), prod_8_unit VARCHAR(255),
 prod_1_rate VARCHAR(255), prod_2_rate VARCHAR(255), prod_3_rate VARCHAR(255), prod_4_rate VARCHAR(255), prod_5_rate VARCHAR(255), prod_6_rate VARCHAR(255), prod_7_rate VARCHAR(255), prod_8_rate VARCHAR(255),
 prod_1_total VARCHAR(255), prod_2_total VARCHAR(255), prod_3_total VARCHAR(255), prod_4_total VARCHAR(255), prod_5_total VARCHAR(255), prod_6_total VARCHAR(255), prod_7_total VARCHAR(255), prod_8_total VARCHAR(255),
 total VARCHAR(255), vat_value VARCHAR(255), vat_amt VARCHAR(255), shipping_chgs VARCHAR(255), grand_total VARCHAR(255), rupees_in_words TEXT);
CREATE TABLE IF NOT EXISTS tax_invoice (
 id INT AUTO_INCREMENT PRIMARY KEY,
 party_name VARCHAR(255), party_address TEXT, invoice_no VARCHAR(255), invoice_date VARCHAR(255),
 dc_no VARCHAR(255), dc_date VARCHAR(255), order_no VARCHAR(255), order_date VARCHAR(255),
 shipping TEXT, tin_no VARCHAR(255),
 prod_1 TEXT, prod_2 TEXT, prod_3 TEXT, prod_4 TEXT, prod_5 TEXT, prod_6 TEXT, prod_7 TEXT, prod_8 TEXT,
 prod_1_qty TEXT, prod_2_qty TEXT, prod_3_qty TEXT, prod_4_qty TEXT, prod_5_qty TEXT, prod_6_qty TEXT, prod_7_qty TEXT, prod_8_qty TEXT,
 prod_1_unit TEXT, prod_2_unit TEXT, prod_3_unit TEXT, prod_4_unit TEXT, prod_5_unit TEXT, prod_6_unit TEXT, prod_7_unit TEXT, prod_8_unit TEXT,
 prod_1_rate TEXT, prod_2_rate TEXT, prod_3_rate TEXT, prod_4_rate TEXT, prod_5_rate TEXT, prod_6_rate TEXT, prod_7_rate TEXT, prod_8_rate TEXT,
 prod_1_total TEXT, prod_2_total TEXT, prod_3_total TEXT, prod_4_total TEXT, prod_5_total TEXT, prod_6_total TEXT, prod_7_total TEXT, prod_8_total TEXT,
 total VARCHAR(255), vat VARCHAR(255), vat_amt VARCHAR(255), grand_total VARCHAR(255), rupees_in_words TEXT, invoice_type VARCHAR(255),
 prod_1_cgst TEXT, prod_2_cgst TEXT, prod_3_cgst TEXT, prod_4_cgst TEXT, prod_5_cgst TEXT, prod_6_cgst TEXT, prod_7_cgst TEXT, prod_8_cgst TEXT,
 prod_1_sgst TEXT, prod_2_sgst TEXT, prod_3_sgst TEXT, prod_4_sgst TEXT, prod_5_sgst TEXT, prod_6_sgst TEXT, prod_7_sgst TEXT, prod_8_sgst TEXT,
 prod_1_igst TEXT, prod_2_igst TEXT, prod_3_igst TEXT, prod_4_igst TEXT, prod_5_igst TEXT, prod_6_igst TEXT, prod_7_igst TEXT, prod_8_igst TEXT,
 prod_1_hsn TEXT, prod_2_hsn TEXT, prod_3_hsn TEXT, prod_4_hsn TEXT, prod_5_hsn TEXT, prod_6_hsn TEXT, prod_7_hsn TEXT, prod_8_hsn TEXT,
 prod_1_cgst_amt TEXT, prod_2_cgst_amt TEXT, prod_3_cgst_amt TEXT, prod_4_cgst_amt TEXT, prod_5_cgst_amt TEXT, prod_6_cgst_amt TEXT, prod_7_cgst_amt TEXT, prod_8_cgst_amt TEXT,
 prod_1_sgst_amt TEXT, prod_2_sgst_amt TEXT, prod_3_sgst_amt TEXT, prod_4_sgst_amt TEXT, prod_5_sgst_amt TEXT, prod_6_sgst_amt TEXT, prod_7_sgst_amt TEXT, prod_8_sgst_amt TEXT,
 prod_1_igst_amt TEXT, prod_2_igst_amt TEXT, prod_3_igst_amt TEXT, prod_4_igst_amt TEXT, prod_5_igst_amt TEXT, prod_6_igst_amt TEXT, prod_7_igst_amt TEXT, prod_8_igst_amt TEXT,
 cgst_total VARCHAR(255), sgst_total VARCHAR(255), igst_total VARCHAR(255),
 prod_1_gtotal TEXT, prod_2_gtotal TEXT, prod_3_gtotal TEXT, prod_4_gtotal TEXT, prod_5_gtotal TEXT, prod_6_gtotal TEXT, prod_7_gtotal TEXT, prod_8_gtotal TEXT,
 grand_grand_total VARCHAR(255), total_gst VARCHAR(255), transporter VARCHAR(255), vehicle_no VARCHAR(255), state_code VARCHAR(255));

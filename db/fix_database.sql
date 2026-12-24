-- online_pharmacy fix script. Run AFTER taking a full backup.
-- Safe to run once.

-- 1) Stock value report: sold quantity was not being subtracted
DROP PROCEDURE IF EXISTS sp_GetTotalSummeryReport;
DELIMITER $$
CREATE PROCEDURE `sp_GetTotalSummeryReport` (IN `startDate` DATE, IN `endDate` DATE)   SELECT 
    FORMAT(IFNULL(SUM(s.stock_in_total_amount), 0.00), 2) AS total_purchase_amount,
    FORMAT(IFNULL(SUM(s.stock_out_total_amount), 0.00), 2) AS total_sales_amount,
    FORMAT(
        IFNULL(
            (SELECT SUM(ft.amount) 
             FROM finance_accounts fa
             JOIN finance_transactions ft ON fa.id = ft.acid 
             WHERE fa.account_group_code LIKE '2%' 
               AND fa.id != 13 
               AND ft.voucher_date BETWEEN startDate AND endDate),
            0.00
        ), 2
    ) AS total_expense_amount,
    FORMAT(
        IFNULL(
            (SELECT SUM(x.qty * COALESCE(x.avg_cost, pr.purchase_price, 0))
             FROM (
                 SELECT product_id,
                        SUM(IFNULL(stock_in_quantity,0)) - SUM(IFNULL(stock_out_quantity,0)) AS qty,
                        SUM(CASE WHEN invoice_no REGEXP '^(PUR|FPR)' THEN stock_in_total_amount END)
                          / NULLIF(SUM(CASE WHEN invoice_no REGEXP '^(PUR|FPR)' THEN stock_in_quantity END), 0) AS avg_cost
                 FROM stocks
                 WHERE stock_date < endDate + INTERVAL 1 DAY
                 GROUP BY product_id
             ) AS x
             JOIN products pr ON pr.id = x.product_id
             WHERE x.qty > 0
            ), 0.00
        ), 2
    ) AS current_stock_amount
FROM stocks AS s
WHERE s.stock_date >= startDate AND s.stock_date < endDate + INTERVAL 1 DAY$$
DELIMITER ;

-- 2) Sales rows with cost price 0 (profit was overstated).
--    These are ESTIMATES: average PUR/FPR (factory receive) price, else the product's current purchase price.
CREATE TABLE backup_stocks_cost AS
  SELECT id, purchase_price FROM stocks WHERE stock_type='Out' AND IFNULL(purchase_price,0)=0;

UPDATE stocks s
JOIN products p ON p.id = s.product_id
LEFT JOIN (
  SELECT product_id, SUM(stock_in_total_amount)/NULLIF(SUM(stock_in_quantity),0) AS cost
  FROM stocks WHERE invoice_no REGEXP '^(PUR|FPR)' GROUP BY product_id
) a ON a.product_id = s.product_id
SET s.purchase_price = COALESCE(NULLIF(a.cost,0), p.purchase_price)
WHERE s.stock_type='Out' AND IFNULL(s.purchase_price,0)=0;

-- 3) Missing primary keys
ALTER TABLE `activity_log` MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);
ALTER TABLE `allowances` MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);
ALTER TABLE `allowance_options` MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);
ALTER TABLE `deduction_heads` MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);
ALTER TABLE `deduction_options` MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);

-- 4) Check only: negative stock (count the shelf physically, then adjust)
SELECT p.id, p.product_name, SUM(IFNULL(s.stock_in_quantity,0))-SUM(IFNULL(s.stock_out_quantity,0)) AS stock
FROM stocks s JOIN products p ON p.id=s.product_id
GROUP BY p.id, p.product_name HAVING stock < 0;

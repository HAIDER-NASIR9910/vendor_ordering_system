-- Haider Nasir(B24S0308AI088)
-- ATTA-UR-REHMAN
-- OWNULLAH
use Vendor_Food_Systemss;

create table admin_staff (
    admin_id int primary key auto_increment,
    role_ varchar(50) default 'nan',
    field varchar(100) default 'nan'
);

-- vendors table
create table vendors (
    vendor_id int primary key auto_increment,
    vendor_name varchar(100) not null,
    shop_name varchar(100) default 'nan',
    food_type varchar(50),
    location varchar(150),
    admin_id int,
    foreign key (admin_id) references admin_staff(admin_id)
);

-- customers table
create table customers (
    customer_id int primary key auto_increment,
    name_ varchar(100) default 'nan',
    user_name varchar(50) unique,
    contact_info varchar(100)
);

-- menu table
create table menu (
    menu_id int primary key auto_increment,
    vendor_id int,
    item_name varchar(100) default 'nan',
    price decimal(8,2) check (price > 0),
    foreign key (vendor_id) references vendors(vendor_id)
);

-- discount coupons table
create table discount_coupons (
    coupon_id int primary key auto_increment,
    code_ varchar(20) unique,
    discount_percentage decimal(5,2) check (discount_percentage <= 100),
    expiry_date date,
    vendor_id int,
    foreign key (vendor_id) references vendors(vendor_id)
);

-- orders table
create table orders (
    order_id int primary key auto_increment,
    customer_id int,
    vendor_id int,
    order_date date,
    total_amount decimal(10,2) check (total_amount >= 0),
    payment_method varchar(50),
    foreign key (customer_id) references customers(customer_id),
    foreign key (vendor_id) references vendors(vendor_id)
);

-- reviews table
create table reviews (
    review_id int primary key auto_increment,
    customer_id int,
    vendor_id int,
    order_id int,
    rating int check (rating between 1 and 5),
    foreign key (customer_id) references customers(customer_id),
    foreign key (vendor_id) references vendors(vendor_id),
    foreign key (order_id) references orders(order_id)
);

-- daily sales table
create table daily_sales (
    sale_id int primary key auto_increment,
    vendor_id int,
    date_ date,
    total_sales decimal(10,2),
    foreign key (vendor_id) references vendors(vendor_id)
);

-- insert values
insert into admin_staff (role_, field) values
('manager', 'quality check'),
('finance', 'accounts'),
('supervisor', 'operations');

insert into vendors (vendor_name, shop_name, food_type, location, admin_id) values
('ali foods', 'ali’s biryani point', 'pakistani', 'lahore', 1),
('pizza house', 'italiano pizza', 'italian', 'karachi', 2),
('burger den', 'fastfood hub', 'american', 'islamabad', 3);

insert into customers (name_, user_name, contact_info) values
('haider khan', 'haider123', 'haider@gmail.com'),
('atta ullah', 'atta20', 'atta@yahoo.com'),
('aimal khan', 'aimalai', 'aimal@outlook.com');

insert into menu (vendor_id, item_name, price) values
(1, 'chicken biryani', 350),
(2, 'pepperoni pizza', 1200),
(3, 'zinger burger', 550);

insert into discount_coupons (code_, discount_percentage, expiry_date, vendor_id) values
('food10', 10, '2025-12-31', 1),
('pizza15', 15, '2025-11-30', 2),
('burger5', 5, '2025-10-30', 3);

insert into orders (customer_id, vendor_id, order_date, total_amount, payment_method) values
(1, 1, '2025-10-01', 700, 'cash'),
(2, 2, '2025-10-03', 1200, 'card'),
(3, 3, '2025-10-05', 550, 'cash');

insert into reviews (customer_id, vendor_id, order_id, rating) values
(1, 1, 1, 5),
(2, 2, 2, 4),
(3, 3, 3, 5);

insert into daily_sales (vendor_id, date_, total_sales) values
(1, '2025-10-01', 700),
(2, '2025-10-03', 1200),
(3, '2025-10-05', 550);


select * from vendors;

-- order vendors alphabetically
select vendor_name from vendors order by vendor_name asc;

-- select customers whose name starts with 'a'
select * from customers where name_ like 'a%';

-- group total sales by vendor
select vendor_id, sum(total_sales) as total from daily_sales group by vendor_id;

-- count total number of orders
select count(order_id) as total_orders from orders;

-- display orders between two dates
select * from orders 
where order_date between '2025-10-01' and '2025-10-04';


-- alter commands
alter table customers add city varchar(50) default 'unknown';
alter table vendors modify location varchar(200);
alter table admin_staff rename column role_ to admin_role;

-- rename table
rename table vendors to vendor_info;

-- update total amount
update orders set total_amount = 800 where order_id = 1;


-- truncate daily sales
truncate table daily_sales;

-- min, max, avg
select min(price) as min_price from menu;
select max(price) as max_price from menu;
select avg(price) as avg_price from menu;

-- distinct and in
select distinct food_type from vendor_info;
select * from orders where vendor_id in (1, 3);

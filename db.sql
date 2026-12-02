MariaDB [(none)]> create database d2;
Query OK, 1 row affected (0.007 sec)

MariaDB [(none)]> use d2;
Database changed
MariaDB [d2]> create table user(id int primary key auto_increment,name varchar(50),email varchar(50),password varchar(255),mobile number bigint,food varchar(50),city varchar(50),address varchar(50));
ERROR 1064 (42000): You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'bigint,food varchar(50),city varchar(50),address varchar(50))' at line 1
MariaDB [d2]> create table user(id int primary key auto_increment,name varchar(50),email varchar(50),password varchar(255),number bigint,food varchar(50),city varchar(50),address varchar(50));
Query OK, 0 rows affected (0.036 sec)

MariaDB [d2]> create table menu(id int primary key auto_increment,dish varchar(50),category varchar(50),type varchar(50),price int,available_date date,description varchar(100);
ERROR 1064 (42000): You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '' at line 1
MariaDB [d2]> create table menu(id int primary key auto_increment,dish varchar(50),category varchar(50),type varchar(50),price int,available_date date,description varchar(100));
Query OK, 0 rows affected (0.016 sec)

MariaDB [d2]> create table user(id int primary key auto_increment,name varchar(50),email varchar(50),password varchar(255),mobile bigint,food varchar(50),city varchar(50),address varchar(50));
ERROR 1050 (42S01): Table 'user' already exists
MariaDB [d2]> create table user1(id int primary key auto_increment,name varchar(50),email varchar(50),password varchar(255),mobile bigint,food varchar(50),city varchar(50),address varchar(50));
Query OK, 0 rows affected (0.036 sec)
# Library-management-system
# 图书管理系统

The library management system is a library management system for small-scale scenarios (such as home libraries), which can use Tencent Cloud's SMS interface ( self-developed) to push messages.
图书馆管理系统是一个适用于小型场景（如家庭图书馆）的图书馆管理系统，可以使用腾讯云的短信接口或其他接口（需要二开）进行消息推送

# 功能 Features
内置五大模块  “录入书本”、“借书”、“还书”、“书本查询”、“借书记录”  </br>
Built-in five modules: "Book Entry", "Borrowing Books", "Returning Books", "Book Inquiry, "Borrowing Records"

<img width="1564" height="822" alt="image" src="https://github.com/user-attachments/assets/de0086ff-5cd6-4dd1-bb20-bb4a13d44d13" />


## 功能一：录入书本 Function one: Enter books
在配置好api后，可通过输入书本的ISBN码（条码）进行查阅，系统会自动将书本信息列出</br>
After configuring the api, you can search by entering the ISBN code (barcode) of the book, and the system will list the book information.

<img width="1043" height="758" alt="image" src="https://github.com/user-attachments/assets/e6b7c74d-8364-4dd0-94f9-10978944a878" />


## 功能二：借书 Function two: Borrow books
录入书本后，在该界面再次扫描书本条形码，填入借阅人信息，即可完成借阅</br>
After entering the books, scan the barcode of the books on this interface again, fill in the information of the borrower and the borrowing can be completed.

<img width="945" height="885" alt="image" src="https://github.com/user-attachments/assets/575b714b-2c22-47da-ad2a-5c98f348e550" />


## 功能三：还书
书本被借阅后，用户还书只需在“还书”页面扫描书本条形码即可还书

<img width="1052" height="721" alt="image" src="https://github.com/user-attachments/assets/df52fd72-7b57-4334-9973-f6febd4cdee1" />


## 功能四：查书
该功能为快速查找书本详细信息而创作，下方自动显示图书馆内当前书本的数量

<img width="1088" height="789" alt="image" src="https://github.com/user-attachments/assets/877261bf-f842-4859-a720-a3a3e511a18e" />


## 功能五：借书记录
该页面会显示所有借书、还书的记录，且可以通过短信的方式进行提醒

<img width="1205" height="639" alt="image" src="https://github.com/user-attachments/assets/f50066de-2758-4f67-931c-65df42947566" />
<img width="1260" height="623" alt="image" src="https://github.com/user-attachments/assets/55228cb0-8ae6-49b9-8efc-da4a56c47e29" />

# 部署方式

## 一、安装
* 在服务器安装NGINX服务器 </br>
  Ubuntu/Debian 系统
  ``` bash
  # 更新软件包索引
  sudo apt update

  # 安装 Nginx
  sudo apt install -y nginx

  # 启动 Nginx 服务
  sudo systemctl start nginx

  # 设置开机自启
  sudo systemctl enable nginx

  # 验证安装（查看版本）
  nginx -v
  ```
  CentOS/RHEL 系统
  ``` bash
  # 安装 EPEL 源（CentOS 需先装这个才能找到 Nginx）
  sudo yum install -y epel-release
  
  # 安装 Nginx
  sudo yum install -y nginx
  
  # 启动 Nginx 服务
  sudo systemctl start nginx
  
  # 设置开机自启
  sudo systemctl enable nginx
  
  # 验证安装
  nginx -v
  ```
* 安装mysql数据库 </br>
  Ubuntu/Debian 系统
  ```bash
  # 更新软件包索引
  sudo apt update
  
  # 安装 MySQL 服务器
  sudo apt install -y mysql-server
  
  # 启动 MySQL 服务
  sudo systemctl start mysql
  
  # 设置开机自启
  sudo systemctl enable mysql
  
  # 安全配置（设置root密码、移除匿名用户等，按提示操作）
  sudo mysql_secure_installation
  
  # 验证安装（查看版本）
  mysql --version
  ```
  CentOS/RHEL 系统
  ``` bash
  # 下载并安装 MySQL 官方 YUM 源
  sudo wget https://dev.mysql.com/get/mysql80-community-release-el8-3.noarch.rpm
  sudo rpm -ivh mysql80-community-release-el8-3.noarch.rpm
  
  # 安装 MySQL 服务器
  sudo yum install -y mysql-community-server
  
  # 启动 MySQL 服务
  sudo systemctl start mysqld
  
  # 设置开机自启
  sudo systemctl enable mysqld
  
  # 查看初始临时密码（CentOS 安装后会生成临时密码，需替换）
  sudo grep 'temporary password' /var/log/mysqld.log
  
  # 安全配置（修改临时密码、加固安全，按提示操作）
  sudo mysql_secure_installation
  
  # 验证安装
  mysql --version
  ```
* 二、下载源码
  ``` bash
  git clone https://github.com/xuzhouyongye/Library-management-system.git
  ```
  安装腾讯云短信SDK（或自己开发）
  ``` bash
  composer require tencentcloud/tencentcloud - sdk - php
  ```

  推荐使用宝塔面板部署（https://bt.cn/ ）

* 三、修改配置
  需修改文件：</br> api_proxy.php - 改为自己的API</br>
              config.php - 改为自己的数据库账号</br>
              send_reminder.php、send_reminder_single.php - 改为自己的短信接口

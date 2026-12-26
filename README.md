# CloudNova – AWS Web Application Deployment

## Project Overview
CloudNova is a PHP-based web application deployed on AWS EC2. It allows visitors to register their names, stores the information in a MariaDB database, and displays registered visitors.

## Technologies Used
- AWS EC2
- AWS VPC
- Amazon S3
- Application Load Balancer
- AWS IAM
- Amazon CloudWatch
- Apache
- PHP
- MariaDB

## Architecture
- Presentation: Web interface served by Apache.
- Application: PHP application logic.
- Database: MariaDB hosted on the same EC2 instance.

**Note:** The current implementation has the application and database on one EC2 instance.
## Features
- Visitor registration form.
- Stores visitor details in MariaDB.
- Displays registered visitors.
- S3 static website hosting.
- Application Load Balancer integration.
- IAM role with S3 read-only permissions.
- CloudWatch CPU monitoring and alarm.

## AWS Resources
- VPC: F13-Project-VPC
- EC2: F13-Web-Server-1
- S3: f13-project-static-20261224
- ALB: CloudNova-ALB
- Target Group: CloudNova-TG
- Auto Scaling Group: CloudNova-ASG

## Database
Database name: `cloudnova`

Table: `visitors`

Fields:
- id
- name
- created_at

## Future Improvements
- Separate application and database tiers.
- Integrate Amazon RDS.
- Test Auto Scaling with multiple instances.
- Configure HTTPS.
- Implement CI/CD.

## Project Type
Hands-on AWS Cloud Computing Project.
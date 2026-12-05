# Pet Adoption Board 🏠🐶🐱
 
A university coursework project using PHP symfony, Boostrap @5.3.3, SMTP with TLS encryption for PHPEmail Service, and modern MVC structure

Coursework link [coursework](https://github.com/Macy2107/COMP1841/blob/d4d522ffbc0a8ed6c1e5e011350e31dea0f68ae3/001512587_Bui_My_COMP1841_2026%2001%2012%20(4).pdf)

![homepage](https://github.com/Macy2107/COMP1841/blob/main/Screenshot%202026-12-02%20at%2010.23.53.png?raw=true)

![donate](https://github.com/Macy2107/COMP1841/blob/main/Screenshot%202026-12-02%20at%2010.32.05.png?raw=true)
 
## 🚀 Getting Started
 
1. Clone, or download the copied repo link
2. Download and run it in your IDE (VS Code, or PhpStorm)
3. Configure the database PDO connection with your `.env` file and XAMPP, running it on htdocs
4. Run it with the main path `http://localhost/COMP1841/Pet%20Adoption%20Board/public/home`
   
## 🌐 Live Pages
 
| Page | File | Description |
|---|---|---|
| Home | `public/home` | Landing page with pet entry form and 3 recent pet profiles banner |
| My Posts | `public/myposts` | Curated playlist of favorite tracks with notes |
| Pet Profiles | `public/profiles` | Pet profiles selection with the adoption button for email confirmation |
| Donate | `home/donate` | Feedback form for visitor questions and messages |
 
## 🛠️ Built With
 
- **HTML5** — semantic structure
- **CSS** — @media for responsiveness
- **PHP (symfony)** — Handle user logic
- **Bootstrap 5** — utility classes and icon set (Bootstrap Icons)
- **Google Fonts** — Ubuntu Sans Mono, sans serif
- **PDO Connection** - XAMPP, MySQL, monitor at PHPMyAdmin Server, Apache Server, MariaDB
  
## 📁 Project Structure (using MVC)
 
```
.
├── Controllers
│   ├── HomeController.php
│   ├── MailController.php
│   ├── MyPostsController.php
│   └── ProfilesController.php
├── Core
│   ├── App.php
│   ├── Controller.php
│   └── Database.php
├── Models
│   └── Pet.php
├── Services
│   ├── AdoptionValidatorTest.php
│   ├── MailService.php
│   └── PHPMailer.php
├── Views
│   ├── donate
│   │   └── index.php
│   ├── home
│   │   └── index.php
│   ├── layout
│   │   └── main.php
│   ├── myposts
│   │   ├── create.php
│   │   ├── delete.php
│   │   ├── edit.php
│   │   └── index.php
│   ├── partials
│   │   ├── alert.php
│   │   ├── footer.php
│   │   ├── header.php
│   │   ├── pet_form.php
│   │   └── search_bar.php
│   └── profiles
│       ├── index.php
│       └── show.php
└── helpers.php

12 directories, 26 files
```
 
## ✨ Key Features
 
- **Responsive design** — layout adapts across mobile, tablet, and desktop
- **CRUD operations** - create, read, delete, update
- **Send email** - via adoption button

## 🎨 Design System
 
Based on Figma prototypes, with light and pastel mint and milk white color palette, easy-to-read, medium-level contrast
![color & typo](https://github.com/Macy2107/COMP1841/blob/main/Screenshot%202026-12-02%20at%2010.39.52.png?raw=true)
[figma link](https://www.figma.com/design/Vkhp5xYgchCpaZn3eekVEl/Wireframes_Web_Programming_1?node-id=0-1&t=FLoX5zbquFEnM4Y4-0)

## 📋 Future Improvements
 
- [ ] Enhance contrast level
- [ ] GDPR compliances, cookies configurations
- [ ] Register form, login/signup
- [ ] Chat box, community support to connect with people instantly
- [ ] Status (Pending, Available, Adopted, Cancelled)

## 🩵 Project Disclaimer
[disclaimer & information here ](https://github.com/Macy2107/COMP1841/blob/b60e9b04db128ae24a88bb093bf08c571824e3b0/Project%20Disclaimer.pdf)

## ❌ Warning
Please do not delete my other files I added as the homepage, donation page, coursework link, project disclaimer link, except of you had already downloaded the project
Due to the README most-necessary information must be displayed with these components

## 📬 Contact
 
Find me via the links on the [Contact page](./contact.html) — LinkedIn, GitHub, or email.
 
## 📄 License
 
Personal project — created as part of university of Greenwich coursework (COMP1841 Web Programming 1).

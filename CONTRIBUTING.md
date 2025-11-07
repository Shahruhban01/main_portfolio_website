# Contributing to Portfolio Website

First off, thank you for considering contributing to this project! It's people like you that make this portfolio system better for everyone.

## Table of Contents

- [Code of Conduct](#code-of-conduct)
- [How Can I Contribute?](#how-can-i-contribute)
- [Development Setup](#development-setup)
- [Coding Standards](#coding-standards)
- [Commit Guidelines](#commit-guidelines)
- [Pull Request Process](#pull-request-process)

## Code of Conduct

This project and everyone participating in it is governed by our Code of Conduct. By participating, you are expected to uphold this code.

### Our Standards

- Using welcoming and inclusive language
- Being respectful of differing viewpoints and experiences
- Gracefully accepting constructive criticism
- Focusing on what is best for the community
- Showing empathy towards other community members

## How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check existing issues. When creating a bug report, include:

- **Clear title and description**
- **Steps to reproduce** the problem
- **Expected behavior**
- **Actual behavior**
- **Screenshots** (if applicable)
- **Environment details** (OS, PHP version, MySQL version, browser)

**Example Bug Report:**

Title: Login fails with correct credentials

Description:
When attempting to login with valid admin credentials, the system returns "Login failed" error.

Steps to Reproduce:

Navigate to /admin/login.php

Enter username: admin

Enter password: Admin@123

Click "Login"

Expected: User should be logged in and redirected to dashboard
Actual: Error message "Login failed. Please try again."

Environment:

OS: Windows 10

PHP: 7.4.3

MySQL: 5.7.31

Browser: Chrome 95

Additional Context:
Database connection is working. User exists in database.

text

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion, include:

- **Clear title**
- **Detailed description** of the suggested enhancement
- **Use case** - why is this enhancement useful?
- **Possible implementation** (optional)
- **Mockups/Examples** (if applicable)

### Your First Code Contribution

Unsure where to begin? Look for issues tagged with:

- `good first issue` - Simple issues perfect for beginners
- `help wanted` - Issues that need attention
- `documentation` - Documentation improvements

### Pull Requests

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Make your changes
4. Test thoroughly
5. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
6. Push to the branch (`git push origin feature/AmazingFeature`)
7. Open a Pull Request

## Development Setup

### Prerequisites

- PHP 7.4+
- MySQL 5.7+
- Composer (optional)
- Git

### Setup Steps

Clone the repository
git clone https://github.com/yourusername/portfolio-website.git
cd portfolio-website

Create database
mysql -u root -p
CREATE DATABASE portfolio_db;
USE portfolio_db;
SOURCE database/schema.sql;
EXIT;

Configure database
cp config/Database.php.example config/Database.php

Edit config/Database.php with your credentials
Set permissions
chmod 777 uploads/
chmod 666 config/settings.json

Start development server
php -S localhost:8000

text

## Coding Standards

### PHP

Follow PSR-12 coding standards:

<?php namespace App\Classes; class ExampleClass { private $property; public function exampleMethod($param) { if ($param) { // Do something } return $this->property; } } ``` **Key Points:** - Use 4 spaces for indentation (no tabs) - Opening braces on same line for methods - Use camelCase for methods and properties - Use PascalCase for class names - Add docblocks for all classes and methods - Keep lines under 120 characters **Example Docblock:** ``` /** * Calculate reading time for content * * @param string $content The content to analyze * @return int Reading time in minutes */ public function calculateReadingTime($content) { $wordCount = str_word_count(strip_tags($content)); return ceil($wordCount / 200); } ``` ### JavaScript ``` // Use ES6+ features const fetchData = async () => { try { const response = await fetch('/api/data'); const data = await response.json(); return data; } catch (error) { console.error('Error fetching data:', error); } }; // Use meaningful variable names const userList = document.getElementById('user-list'); // Add comments for complex logic // Calculate discount based on user tier and purchase amount const discount = calculateDiscount(userTier, amount); ``` ### SQL ``` -- Use uppercase for SQL keywords -- Use meaningful table and column names -- Add indexes for frequently queried columns SELECT u.id, u.username, u.email FROM users u INNER JOIN user_roles ur ON u.id = ur.user_id WHERE u.is_active = 1 ORDER BY u.created_at DESC; ``` ### HTML/CSS ``` <!-- Use semantic HTML --> <article class="blog-post"> <header class="post-header"> <h1 class="post-title">Post Title</h1> </header> <div class="post-content"> <!-- Content here --> </div> </article> ``` ``` /* Use BEM naming convention */ .blog-post {} .blog-post__header {} .blog-post__title {} .blog-post--featured {} /* Group related properties */ .element { /* Positioning */ position: relative; top: 0; /* Display & Box Model */ display: flex; width: 100%; padding: 10px; margin: 0 auto; /* Typography */ font-size: 16px; line-height: 1.5; /* Visual */ background: #fff; border: 1px solid #ccc; /* Animation */ transition: all 0.3s ease; } ``` ## Commit Guidelines ### Commit Message Format ``` <type>(<scope>): <subject> <body> <footer> ``` **Types:** - `feat`: New feature - `fix`: Bug fix - `docs`: Documentation changes - `style`: Code style changes (formatting, semicolons, etc.) - `refactor`: Code refactoring - `perf`: Performance improvements - `test`: Adding tests - `chore`: Build tasks, config changes **Examples:** ``` feat(blog): add reading time calculation Add automatic reading time calculation for blog posts based on word count. Assumes average reading speed of 200 words per minute. Closes #123 ``` ``` fix(auth): resolve login session timeout issue Sessions were expiring prematurely due to incorrect timeout setting. Updated session configuration to use 30-day expiry. Fixes #456 ``` ### Commit Best Practices - Use present tense ("Add feature" not "Added feature") - Keep first line under 50 characters - Reference issues and pull requests - One logical change per commit - Test before committing ## Pull Request Process ### Before Submitting - [ ] Code follows project style guidelines - [ ] Self-review of code completed - [ ] Comments added for complex logic - [ ] Documentation updated (if needed) - [ ] No new warnings or errors introduced - [ ] All tests pass - [ ] Changes tested locally ### PR Template ``` ## Description Brief description of changes made. ## Type of Change - [ ] Bug fix - [ ] New feature - [ ] Breaking change - [ ] Documentation update ## How Has This Been Tested? Describe the tests that you ran. ## Screenshots (if applicable) Add screenshots to demonstrate changes. ## Checklist - [ ] My code follows the style guidelines - [ ] I have performed a self-review - [ ] I have commented my code - [ ] I have made corresponding documentation changes - [ ] My changes generate no new warnings - [ ] I have added tests that prove my fix/feature works - [ ] All tests pass locally ``` ### Review Process 1. Maintainers will review your PR within 48-72 hours 2. Address any requested changes 3. Once approved, maintainers will merge your PR 4. Your contribution will be credited in CHANGELOG ## Testing ### Manual Testing Before submitting, test: 1. **Authentication** - Login with valid/invalid credentials - Remember me functionality - Logout 2. **CRUD Operations** - Create new records - Read/view records - Update existing records - Delete records 3. **Permissions** - Test with different user roles - Verify permission restrictions 4. **Frontend** - Test on different browsers - Check responsive design - Verify all links work ### Test Checklist ``` - [ ] Login/Logout works - [ ] All CRUD operations functional - [ ] Permissions enforced correctly - [ ] No SQL errors in logs - [ ] No PHP warnings/errors - [ ] Forms validate properly - [ ] File uploads work - [ ] Links are not broken - [ ] Responsive on mobile - [ ] Works on Chrome, Firefox, Safari ``` ## Documentation When adding new features, update: - **README.md** - Add to features list - **API.md** - Document new endpoints - **USER_MANUAL.md** - Add user-facing instructions - **CHANGELOG.md** - Add to "Unreleased" section - **Code comments** - Explain complex logic ## Questions? - Open an issue with label `question` - Contact maintainers at support@yourwebsite.com - Join our Discord server (if available) ## Recognition Contributors are recognized in: - GitHub contributors list - CHANGELOG.md - Credits page (if applicable) Thank you for contributing! 🎉
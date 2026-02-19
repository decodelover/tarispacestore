# Contributing to Syre Bijouteries

Thank you for your interest in contributing to the Syre Bijouteries Watch Project! We welcome contributions from the community to help make this project better.

## Code of Conduct

Please be respectful and professional in all interactions. We are committed to providing a welcoming and inclusive environment for all contributors.

## How to Contribute

### 1. Fork and Clone

```bash
# Fork the repository on GitHub
git clone https://github.com/YOUR-USERNAME/syre_bijouteries.git
cd syre_bijouteries
git remote add upstream https://github.com/decodelover/syre_bijouteries.git
```

### 2. Create a Feature Branch

```bash
# Update from upstream
git fetch upstream
git checkout upstream/main

# Create your feature branch
git checkout -b feature/your-feature-name
```

### 3. Make Your Changes

- Follow the existing code style and conventions
- Write clean, readable code with comments where necessary
- Test your changes thoroughly
- Keep commits atomic and well-described

### 4. Commit and Push

```bash
# Add your changes
git add .

# Commit with descriptive message
git commit -m "Add feature: describe what you did"

# Push to your fork
git push origin feature/your-feature-name
```

### 5. Create a Pull Request

1. Go to GitHub
2. Click "New Pull Request"
3. Select `main` branch as base
4. Add a clear description of your changes
5. Reference any related issues with #issue-number
6. Submit the PR

## Code Style Guidelines

### PHP
- Follow PSR-2 coding standards
- Use meaningful variable names
- Add PHPDoc comments for functions and classes
- Indent with 4 spaces

```php
/**
 * Brief description of function
 *
 * @param  type    $param1 Description
 * @param  type    $param2 Description
 * @return type             Return value description
 */
public function functionName($param1, $param2) {
    // Implementation
}
```

### HTML/CSS
- Use semantic HTML5 elements
- Follow CSS naming conventions (BEM or similar)
- Maintain consistent indentation (2-4 spaces)
- Comment complex CSS rules

### JavaScript
- Use const/let, avoid var
- Use meaningful function names
- Add comments for complex logic
- Follow ES6+ syntax when possible

## Testing

Before submitting a PR:

1. **Test Locally**
   - Verify your changes work in a local environment
   - Test in multiple browsers if UI changes
   - Check for console errors

2. **Database Changes**
   - Include migration script if database schema changes
   - Test on fresh database setup
   - Document database changes

3. **Security**
   - Validate all user inputs
   - Sanitize output to prevent XSS
   - Check for SQL injection vulnerabilities
   - Use prepared statements

## Reporting Issues

### Bug Reports

Include:
- Detailed description of the bug
- Steps to reproduce
- Expected vs actual behavior
- Screenshots/logs if applicable
- Your environment (PHP version, browser, OS)

### Feature Requests

Include:
- Clear description of the feature
- Why it's needed
- Suggested implementation (optional)
- Use cases and examples

## Documentation

When contributing:

1. **Update README** if dependencies or setup changes
2. **Add Comments** for complex code logic
3. **Create** or update documentation in `/docs/` if needed
4. **Update** CHANGELOG with your changes

## Development Setup

```bash
# Clone and setup
git clone https://github.com/YOUR-USERNAME/syre_bijouteries.git
cd syre_bijouteries

# Install dependencies
composer install

# Setup database
mysql -u root -p < database.sql

# Configure environment
cp .env.example .env
# Edit .env with your settings

# Start development
php -S localhost:8000
```

## Git Commit Messages

Follow these conventions:

```
[TYPE] Brief description (50 chars max)

Detailed explanation if needed (wrap at 72 chars)

- Bullet points for specific changes
- Keep related changes together

Fixes #123
References #456
```

Types:
- `feat:` New feature
- `fix:` Bug fix
- `docs:` Documentation
- `style:` Code style changes
- `test:` Tests
- `refactor:` Code refactoring
- `perf:` Performance improvements
- `chore:` Build, dependencies, etc.

## Review Process

1. A maintainer will review your PR
2. Changes may be requested for:
   - Code quality
   - Security concerns
   - Test coverage
   - Documentation
3. Address feedback by pushing new commits
4. Once approved, your PR will be merged

## Areas We Need Help With

- 🐛 Bug fixes
- 📚 Documentation improvements
- ✨ New features
- 🧪 Test coverage
- 🎨 UI/UX improvements
- 🔒 Security enhancements
- 📱 Mobile responsiveness

## Questions?

- Check [README.md](README.md)
- Check [INSTALLATION.md](INSTALLATION.md)
- Create an issue with your question
- Join our community discussions

## Licensing

By contributing, you agree that your contributions will be licensed under the MIT License.

Thanks for contributing! 🎉

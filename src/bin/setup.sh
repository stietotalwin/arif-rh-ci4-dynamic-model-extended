#!/bin/sh

# Install a pre-commit hook that
# automatically runs phpcs to fix styles
[ -d .git/hooks ] || exit 0
cp src/bin/pre-commit .git/hooks/pre-commit
chmod +x .git/hooks/pre-commit

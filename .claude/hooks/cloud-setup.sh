#!/bin/bash
# SessionStart hook (.claude/settings.json), run on session start and resume.

# core.hooksPath is per-clone config and can't be committed, so set it here.
git -C "$CLAUDE_PROJECT_DIR" config core.hooksPath .githooks 2>/dev/null

# Locally, Docker Compose installs the dependencies.
if [ "$CLAUDE_CODE_REMOTE" != "true" ]; then
  exit 0
fi

cd "$CLAUDE_PROJECT_DIR" && composer install --no-interaction --no-progress --quiet

exit 0

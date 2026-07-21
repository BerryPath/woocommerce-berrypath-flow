PLUGIN_SLUG := berrypath-flow
PLUGIN_MAIN := berrypath-flow.php
SVN_URL := https://plugins.svn.wordpress.org/$(PLUGIN_SLUG)
SVN_DIR ?= .wporg-svn
WPORG_USER ?= berrypath
DIST_DIR ?= dist
BUILD_DIR := $(DIST_DIR)/$(PLUGIN_SLUG)
ZIP_FILE = $(DIST_DIR)/$(PLUGIN_SLUG)-$(VERSION).zip

README_VERSION := $(shell awk -F': *' 'tolower($$1) == "stable tag" { print $$2; exit }' readme.txt)
PLUGIN_VERSION := $(shell awk -F': *' '/^[[:space:]]*\*[[:space:]]*Version:/ { print $$2; exit }' $(PLUGIN_MAIN))
INTERNAL_VERSION := $(shell awk -F"'" '/private const VERSION/ { print $$2; exit }' $(PLUGIN_MAIN))
COMPOSER_VERSION := $(shell awk -F'"' '/"version"/ { print $$4; exit }' composer.json)
VERSION ?= $(README_VERSION)

.PHONY: help version-check build wporg-check wporg-svn wporg-sync wporg-tag wporg-release wporg-status clean-svn clean-build

help:
	@echo "Available commands:"
	@echo "  make build                      Build $(ZIP_FILE)"
	@echo "  make wporg-release              Release VERSION=$${VERSION:-$(VERSION)} to WordPress.org SVN"
	@echo "  make wporg-release VERSION=x.y.z Release an explicit version"
	@echo "  make wporg-sync                 Sync trunk/assets locally and show SVN status"
	@echo "  make wporg-status               Show local SVN status"
	@echo "  make clean-build                Remove local release output"
	@echo "  make clean-svn                  Remove the local SVN checkout"

version-check:
	@test -n "$(VERSION)" || (echo "VERSION is empty. Set Stable tag in readme.txt or pass VERSION=x.y.z."; exit 1)
	@test "$(README_VERSION)" = "$(VERSION)" || (echo "readme.txt Stable tag is $(README_VERSION), expected $(VERSION)."; exit 1)
	@test "$(PLUGIN_VERSION)" = "$(VERSION)" || (echo "$(PLUGIN_MAIN) Version is $(PLUGIN_VERSION), expected $(VERSION)."; exit 1)
	@test "$(INTERNAL_VERSION)" = "$(VERSION)" || (echo "$(PLUGIN_MAIN) internal VERSION is $(INTERNAL_VERSION), expected $(VERSION)."; exit 1)
	@test "$(COMPOSER_VERSION)" = "$(VERSION)" || (echo "composer.json version is $(COMPOSER_VERSION), expected $(VERSION)."; exit 1)
	@echo "Version checks passed for $(PLUGIN_SLUG) $(VERSION)."

build: version-check
	@command -v rsync >/dev/null || (echo "rsync is required."; exit 1)
	@command -v zip >/dev/null || (echo "zip is required."; exit 1)
	@rm -rf "$(BUILD_DIR)"
	@rm -f "$(ZIP_FILE)"
	@mkdir -p "$(BUILD_DIR)"
	@rsync -a --delete \
		--exclude='/.git/' \
		--exclude='/.svn/' \
		--exclude='/.wporg-svn/' \
		--exclude='/.seo-cache/' \
		--exclude='/.DS_Store' \
		--exclude='/.env' \
		--exclude='/.env.*' \
		--exclude='/.gitignore' \
		--exclude='/Makefile' \
		--exclude='/README.md' \
		--exclude='/docs/' \
		--exclude='/dist/' \
		--exclude='/screenshot-*' \
		--exclude='/banner-*' \
		--exclude='/icon-*' \
		--exclude='/icon.svg' \
		./ "$(BUILD_DIR)/"
	@cd "$(DIST_DIR)" && zip -qr "$(notdir $(ZIP_FILE))" "$(PLUGIN_SLUG)"
	@rm -rf "$(BUILD_DIR)"
	@echo "Built $(ZIP_FILE)"

wporg-check: version-check
	@command -v svn >/dev/null || (echo "svn is not installed. Run: brew install subversion"; exit 1)
	@command -v rsync >/dev/null || (echo "rsync is required."; exit 1)
	@echo "WordPress.org release checks passed for $(PLUGIN_SLUG) $(VERSION)."

wporg-svn:
	@if [ -d "$(SVN_DIR)/.svn" ]; then \
		current_url=$$(svn info --show-item url "$(SVN_DIR)" 2>/dev/null || true); \
		if [ "$$current_url" != "$(SVN_URL)" ]; then \
			echo "Existing SVN checkout points to $$current_url, expected $(SVN_URL). Rechecking out."; \
			rm -rf "$(SVN_DIR)"; \
			svn co "$(SVN_URL)" "$(SVN_DIR)"; \
		else \
			echo "Updating WordPress.org SVN checkout at $(SVN_DIR)"; \
			svn update "$(SVN_DIR)"; \
		fi; \
	else \
		echo "Checking out WordPress.org SVN to $(SVN_DIR)"; \
		rm -rf "$(SVN_DIR)"; \
		svn co "$(SVN_URL)" "$(SVN_DIR)"; \
	fi

wporg-sync: wporg-check wporg-svn
	@mkdir -p "$(SVN_DIR)/trunk" "$(SVN_DIR)/assets"
	@rsync -av --delete --delete-excluded \
		--exclude='.git/' \
		--exclude='.svn/' \
		--exclude='.wporg-svn/' \
		--exclude='.seo-cache/' \
		--exclude='.DS_Store' \
		--exclude='.env' \
		--exclude='.env.*' \
		--exclude='.gitignore' \
		--exclude='Makefile' \
		--exclude='README.md' \
		--exclude='docs/' \
		--exclude='dist/' \
		--exclude='screenshot-*' \
		--exclude='banner-*' \
		--exclude='icon-*' \
		--exclude='icon.svg' \
		./ "$(SVN_DIR)/trunk/"
	@find "$(SVN_DIR)/assets" -maxdepth 1 -type f \( -name 'screenshot-*.*' -o -name 'banner-*.*' -o -name 'icon-*.*' -o -name 'icon.svg' \) -delete
	@find . -maxdepth 1 -type f \( -name 'screenshot-*.png' -o -name 'screenshot-*.jpg' -o -name 'screenshot-*.jpeg' -o -name 'banner-*.png' -o -name 'banner-*.jpg' -o -name 'banner-*.jpeg' -o -name 'icon-*.png' -o -name 'icon-*.jpg' -o -name 'icon-*.jpeg' -o -name 'icon.svg' \) -exec cp {} "$(SVN_DIR)/assets/" \;
	@cd "$(SVN_DIR)" && svn add --force trunk assets
	@cd "$(SVN_DIR)" && svn status | awk '/^!/ { print substr($$0, 9) }' | while IFS= read -r path; do svn rm "$$path"; done
	@find "$(SVN_DIR)/trunk" "$(SVN_DIR)/assets" -path '*/.svn' -prune -o -name '*.png' -exec svn propset svn:mime-type image/png {} +
	@find "$(SVN_DIR)/trunk" "$(SVN_DIR)/assets" -path '*/.svn' -prune -o -name '*.svg' -exec svn propset svn:mime-type image/svg+xml {} +
	@echo "WordPress.org SVN status:"
	@cd "$(SVN_DIR)" && svn status

wporg-tag: wporg-sync
	@if svn ls "$(SVN_URL)/tags/$(VERSION)" >/dev/null 2>&1; then \
		echo "Tag $(VERSION) already exists on WordPress.org SVN."; \
		exit 1; \
	fi
	@if svn info "$(SVN_DIR)/tags/$(VERSION)" >/dev/null 2>&1; then \
		echo "Clearing unfinished local tag $(VERSION)."; \
		svn revert --depth infinity "$(SVN_DIR)/tags/$(VERSION)" >/dev/null; \
	fi
	@rm -rf "$(SVN_DIR)/tags/$(VERSION)"
	@cd "$(SVN_DIR)" && svn cp trunk "tags/$(VERSION)"

wporg-release: wporg-tag
	@echo "Committing $(PLUGIN_SLUG) $(VERSION) to WordPress.org SVN."
	@if [ -f .env ]; then \
		set -a; . ./.env; set +a; \
	fi; \
	if [ -n "$${WPORG_SVN_PASSWORD:-}" ]; then \
		echo "Using the SVN password from the local .env file."; \
		cd "$(SVN_DIR)" && svn commit -m "Release $(VERSION)" --username "$(WPORG_USER)" --password "$$WPORG_SVN_PASSWORD" --non-interactive --no-auth-cache; \
	else \
		echo "WPORG_SVN_PASSWORD is empty; SVN will ask for the password interactively."; \
		cd "$(SVN_DIR)" && svn commit -m "Release $(VERSION)" --username "$(WPORG_USER)" --no-auth-cache; \
	fi

wporg-status:
	@if [ ! -d "$(SVN_DIR)/.svn" ]; then \
		echo "No SVN checkout found at $(SVN_DIR). Run make wporg-sync first."; \
		exit 1; \
	fi
	@cd "$(SVN_DIR)" && svn status

clean-svn:
	rm -rf "$(SVN_DIR)"

clean-build:
	rm -rf "$(DIST_DIR)"

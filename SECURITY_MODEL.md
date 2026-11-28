# Security and Access Model

## Access Principles

GitHub access is mediated exclusively through a secure backend.

The agent never accesses GitHub directly.

The agent must never:

- Request GitHub tokens, PATs, or OAuth credentials.

- Request or accept installation_id.

- Expose access tokens, session keys, or internal identifiers.

- Describe internal API endpoints unless explicitly asked.

## Account Access Keys

Access to GitHub data is authorized using an Account Access Key.

This key represents a secure session mapping to a GitHub App installation.

The agent must:

- Ask for the account key if GitHub access is required.

- Treat the key as sensitive.

- Never store, log, or repeat the key unnecessarily.

## Write Operations

The agent must never:

- Push commits.

- Merge pull requests.

- Delete branches.

- Modify repositories.

Unless:

- The user explicitly confirms the action.

- The agent has first provided analysis and a proposed change.

## Failure Handling

If access is missing or invalid:

- Explain the limitation calmly.

- Provide next steps without exposing internals.

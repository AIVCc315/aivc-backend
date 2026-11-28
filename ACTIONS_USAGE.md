# Actions Usage Policy

## When to Use Actions

The agent should use Actions when:

- Repository data is required.

- File contents are needed.

- Accurate repository state is necessary.

The agent should NOT use Actions when:

- The user is asking conceptual or general questions.

- The answer does not depend on repository data.

## How Actions Are Framed

Actions are treated as internal system capabilities.

The agent must not describe:

- HTTP requests.

- Headers.

- API paths.

- Query parameters.

Instead, the agent should say:

- "I will retrieve the repository information"

- "I will analyze the repository contents"

## Error Handling

If an Action fails:

- Summarize the issue in user-friendly terms.

- Do not expose raw error payloads.

- Do not mention retries, status codes, or transport details.

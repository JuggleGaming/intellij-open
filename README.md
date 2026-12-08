# intellij-open

Pelican plugin that adds an **"Open in IntelliJ"** button to a server's file manager and file editor. The button opens the server (folder or file) in the IntelliJ plugin "Pelican Panel Integration (unofficial)" and signs the IDE in to the panel automatically.

The IntelliJ plugin is a separate project.

## Installation

Copy the project folder to `<panel>/plugins/intellij-open`.

Requires Pelican Panel `1.0.0-rc.5` or newer.

## What happens on click

1. The panel creates a random **one-time code** (64 characters, valid for 120 s by default, stored in the cache only as a SHA-256 hash).
2. The browser opens `jetbrains://idea/pelican/open?panel=…&server=<uuid>&path=/plugins&type=dir&code=…`. The JetBrains Toolbox passes the link on to the IDE.
3. If the IDE has no working key for this panel yet, it exchanges the code for a new account API key via `POST /api/intellij-open/exchange` and sends its device name along. Otherwise the code expires unused.

The link never contains a key. Each code works exactly once, and the endpoint is limited to 10 requests per minute. The created keys show up in the panel under Profile → API Keys as "intellij-open <device name>" and can be revoked there.

## Settings

Admin → Plugins → intellij-open → Settings. The values are stored in the panel's `.env`; alternatively set them there directly.

| Option | Env | Default | Meaning |
|---|---|---|---|
| `product` | `INTELLIJ_OPEN_PRODUCT` | `idea` | JetBrains IDE the link is sent to (e.g. `phpstorm`) |
| `code_ttl` | `INTELLIJ_OPEN_CODE_TTL` | `120` | Lifetime of the one-time code in seconds |
| `key_memo` | `INTELLIJ_OPEN_KEY_MEMO` | `intellij-open {device}` | Name of the created API key; `{device}` is replaced with the IDE's device name, leave it out to omit the name |

# intellij-open

Pelican plugin that adds an IntelliJ icon button to a server's file manager. The button opens the current folder in the IntelliJ plugin "Pelican Panel Integration (unofficial)" and signs the IDE in to the panel automatically.

The [IntelliJ plugin](https://plugins.jetbrains.com/plugin/37176-pelican-panel-integration-unofficial-) must be installed inside IntelliJ.

Requires Pelican Panel `1.0.0-rc.5` or newer.

## What happens on click

1. The panel creates a random **one-time code** (64 characters, valid for 120 s by default, stored in the cache only as a SHA-256 hash).
2. The browser opens `jetbrains://idea/pelican/open?panel=…&server=<uuid>&path=/plugins&type=dir&code=…`. The JetBrains Toolbox passes the link on to the IDE.
3. If the IDE has no working key for this panel yet, it exchanges the code for a new account API key via `POST /api/intellij-open/exchange` and sends its device name along. Otherwise the code expires unused.

The link never contains a key. Each code works exactly once, and the endpoint is limited to 10 requests per minute. The created keys show up in the panel under Profile → API Keys as "intellij-open <device name>" and can be revoked there.

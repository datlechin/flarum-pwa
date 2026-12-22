import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import HeaderSecondary from 'flarum/forum/components/HeaderSecondary';
import Button from 'flarum/common/components/Button';

// Not in TypeScript's DOM types: only Chromium browsers fire it.
interface BeforeInstallPromptEvent extends Event {
  prompt(): Promise<void>;
  userChoice: Promise<{ outcome: 'accepted' | 'dismissed' }>;
}

const DISMISSED_KEY = 'datlechin-pwa.installDismissed';

let installPrompt: BeforeInstallPromptEvent | null = null;

export default function addInstallButton() {
  window.addEventListener('beforeinstallprompt', (event) => {
    // Stops the browser's own install banner: the button offers the same.
    event.preventDefault();
    installPrompt = event as BeforeInstallPromptEvent;
    m.redraw();
  });

  window.addEventListener('appinstalled', () => {
    installPrompt = null;
    m.redraw();
  });

  extend(HeaderSecondary.prototype, 'items', function (items) {
    if (!installPrompt || sessionStorage.getItem(DISMISSED_KEY)) return;

    items.add(
      'install',
      <Button className="Button Button--link" icon="fas fa-download" onclick={install}>
        {app.translator.trans('datlechin-pwa.forum.header.install_button')}
      </Button>,
      25
    );
  });
}

async function install() {
  const prompt = installPrompt;

  if (!prompt) return;

  // An event can show its prompt only once.
  installPrompt = null;
  m.redraw();

  await prompt.prompt();

  if ((await prompt.userChoice).outcome === 'dismissed') {
    sessionStorage.setItem(DISMISSED_KEY, '1');
  }
}

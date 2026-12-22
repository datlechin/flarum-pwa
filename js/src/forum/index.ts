import app from 'flarum/forum/app';

import addInstallButton from './addInstallButton';

app.initializers.add('datlechin-pwa', () => {
  addInstallButton();
});

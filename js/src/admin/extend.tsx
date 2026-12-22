import app from 'flarum/admin/app';
import Extend from 'flarum/common/extenders';
import Link from 'flarum/common/components/Link';

export default [
  new Extend.Admin()
    .customSetting(() => (
      <p className="helpText">
        {app.translator.trans('datlechin-pwa.admin.settings.core_settings_text', {
          appearance: <Link href={app.route('appearance')} />,
          basics: <Link href={app.route('basics')} />,
        })}
      </p>
    ))
    .setting(() => ({
      setting: 'datlechin-pwa.name',
      type: 'text',
      label: app.translator.trans('datlechin-pwa.admin.settings.name_label'),
      help: app.translator.trans('datlechin-pwa.admin.settings.name_help'),
      placeholder: app.data.settings.forum_title,
    }))
    .setting(() => ({
      setting: 'datlechin-pwa.theme_color',
      type: 'color-preview',
      label: app.translator.trans('datlechin-pwa.admin.settings.theme_color_label'),
      help: app.translator.trans('datlechin-pwa.admin.settings.theme_color_help'),
      placeholder: app.data.settings.theme_primary_color,
    })),
];

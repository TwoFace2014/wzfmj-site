# 本机 WordPress 验证环境

本文件记录用于评估后台维护流程的本机 WordPress 环境。WordPress 核心、插件、媒体和数据库位于被 Git 忽略的 `.local-wp/`，不会推送到 GitHub。

## 已安装组件

- PHP 8.4.28，Homebrew 安装于 `/opt/homebrew/opt/php@8.4/`
- WordPress 7.2
- MariaDB 13.1.2，数据库为 `wzfmj_local`，应用账户为 `wzfmj_app`
- Kadence 1.6.0.2 主题，目前已启用
- Polylang 3.9.3 插件，目前已启用
- Pods 3.3.9.2 插件，目前已启用
- WP-CLI，保存在 `.local-wp/wp-cli.phar`

Pods 在 WordPress 7.2 下会打印翻译加载过早的 PHP Notice。当前 Pods 字段读写测试通过，但需要在主题和插件定案前复核兼容性。MariaDB 数据库完整性检查通过，PHP WordPress HTTP API 可访问 WordPress.org。WP-CLI 曾出现一次 WordPress.org 安全连接警告，重测没有复现。

## 启动与访问

从项目根目录执行：

```sh
/opt/homebrew/opt/php@8.4/bin/php -S 127.0.0.1:8090 -t .local-wp/wordpress
```

- 网站首页：<http://127.0.0.1:8090/>
- 管理后台：<http://127.0.0.1:8090/wp-admin/>
- 本机后台账号信息保存在 `.local-wp/admin-credentials.txt`
- 使用 `Control+C` 停止服务

静态双语首页原型仍运行于 <http://127.0.0.1:4173>。

## 数据库与安全边界

- WordPress 当前连接 Homebrew MariaDB，库名为 `wzfmj_local`。本机应用数据库账户凭据保存在被忽略的 `.local-wp/mariadb-credentials.txt`。
- 迁移前的 SQLite 文件仍保存在 `.local-wp/wzfmj.sqlite`，WordPress web 根目录之外。迁移时创建的 SQLite 数据库、配置和 drop-in 备份也留在 `.local-wp/`。
- SQLite Database Integration 插件保留在本机但处于停用状态，便于对照迁移前环境。
- `.local-wp/` 已加入 `.gitignore`。确认敏感信息不会被提交后再提交代码。
- 这是开发和后台体验验证环境。PHP 内置服务器仅用于本机开发。
- 正式服务器数据库应使用服务器实际支持并经验证的 MySQL 或 MariaDB 配置。

## WP-CLI

查看本机 WordPress 版本和插件：

```sh
/opt/homebrew/opt/php@8.4/bin/php .local-wp/wp-cli.phar --path=.local-wp/wordpress core version
/opt/homebrew/opt/php@8.4/bin/php .local-wp/wp-cli.phar --path=.local-wp/wordpress plugin list
/opt/homebrew/opt/php@8.4/bin/php .local-wp/wp-cli.phar --path=.local-wp/wordpress db check
```

## 已验证的产品双语工作流

- Polylang 已配置中文 `zh` 为默认语言，英文使用 `en` 路由。
- `product` 已加入 Polylang 可翻译内容类型。后台产品菜单已注册。
- Pods 产品类型使用独立数据表，当前字段为型号、磨料、背基、粒度范围、尺寸、工件材料、工序与应用。
- 已临时创建一对中英文草稿，验证语言指定、翻译关联反查和 `model` 字段保存读取。测试产品已永久删除。
- Playwright 桌面端检查确认产品后台列表显示中文、英文筛选状态；新增产品表单显示语言选择和英文翻译入口，Pods 字段可在表单中编辑。
- 后台字段标签目前为英文，编辑界面使用经典编辑器。检查时使用临时 Editor 账户登录，检查完成后该账户已删除。
- `/` 与 `/en/` 均返回 HTTP 200，语言属性分别为 `zh-CN` 和 `en-US`。当前站点尚未设置正式首页，两条路由均显示 Kadence 的未找到/搜索模板。
- 管理后台未登录时会跳转至登录页。

仍需据业务确认字段名称、字段类型、分类层级、产品批量导入和图片维护流程，并建立正式首页及其他页面。

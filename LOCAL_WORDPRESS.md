# 本机 WordPress 验证环境

本文件记录用于评估后台维护流程的本机 WordPress 环境。WordPress 核心、插件、媒体和数据库位于被 Git 忽略的 `.local-wp/`，不会推送到 GitHub。

## 已安装组件

- PHP 8.4.28，Homebrew 安装于 `/opt/homebrew/opt/php@8.4/`
- WordPress 7.2
- Kadence 1.6.0.2 主题，目前已启用
- Polylang 3.9.3 插件，目前已启用
- Pods 3.3.9.2 插件，目前已启用
- WordPress SQLite Database Integration 3.2.1 的数据库 drop-in
- WP-CLI，保存在 `.local-wp/wp-cli.phar`

当前项目日期对应的 WordPress 版本较新，Pods 命令行会显示翻译加载过早的兼容性提示。继续定主题和插件前，要在网站目标 PHP/WordPress 版本上复核，并通过后台实际验证产品类型、自定义字段和中英文内容关联。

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

## 数据和安全边界

- 本机 SQLite 文件位于 `.local-wp/wzfmj.sqlite`，在 WordPress web 根目录之外。
- `.local-wp/` 已加入 `.gitignore`。确认敏感信息不会被提交后再提交代码。
- 这是开发和后台体验验证环境。PHP 内置服务器仅用于本机开发。
- SQLite 当前只用于本机原型测试。正式服务器数据库应使用服务器实际支持并经验证的 MySQL 或 MariaDB 配置。
- MariaDB 的 Homebrew 下载曾在容器镜像源处长时间停滞，目前未安装。

## WP-CLI

查看本机 WordPress 版本和插件：

```sh
/opt/homebrew/opt/php@8.4/bin/php .local-wp/wp-cli.phar --path=.local-wp/wordpress core version
/opt/homebrew/opt/php@8.4/bin/php .local-wp/wp-cli.phar --path=.local-wp/wordpress plugin list
```

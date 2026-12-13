# 本机 WordPress 验证环境

本文件记录用于评估后台维护流程的本机 WordPress 环境。WordPress 核心、插件、媒体和数据库位于被 Git 忽略的 `.local-wp/`，不会推送到 GitHub。

## 已安装组件

- PHP 8.4.28，Homebrew 安装于 `/opt/homebrew/opt/php@8.4/`
- WordPress 7.2
- MariaDB 13.1.2，数据库为 `wzfmj_local`，应用账户为 `wzfmj_app`
- Kadence 1.6.0.2 父主题
- `wzfmj-kadence` 子主题，目前已启用，源码位于仓库 `theme/wzfmj-kadence/`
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

## 当前站点结构

- 中文首页：<http://127.0.0.1:8090/>
- 英文首页：<http://127.0.0.1:8090/en/>
- 中文产品中心：<http://127.0.0.1:8090/products/>
- 英文产品中心：<http://127.0.0.1:8090/en/our-products/>
- 中文关于、应用、联系：`/about/`、`/applications/`、`/contact/`
- 英文关于、应用、联系：`/en/about-gofine/`、`/en/solutions/`、`/en/contact-us/`

Polylang 已启用 `redirect_lang`，英文静态首页固定为 `/en/`。英文页面使用独立英文 slug，避免与中文页面路径冲突。

页面模板已经绑定到 WordPress 页面属性，不依赖 slug：

- 产品中心：`page-products.php`
- 关于五子方：`page-about.php`
- 应用方案：`page-applications.php`
- 联系我们：`page-contact.php`

导航当前由主题按当前语言页面生成；后续需要后台可视化菜单时，可在 Polylang 菜单语言设置完成后切换到 WordPress 菜单。

## 初始化脚本

`scripts/setup-wordpress.php` 可重复执行，负责：

- 把 `product` 和 `product_category` 加入 Polylang 可翻译类型。
- 创建中英文产品分类树及翻译关联。
- 创建中英文首页、产品、应用、关于、联系页面及翻译关联。
- 绑定页面模板并设置静态首页。
- 将 Pods 产品字段标签改为中文，并补充包装、亮点、应用、注意事项和技术资料链接字段。

执行方式：

```sh
/opt/homebrew/opt/php@8.4/bin/php .local-wp/wp-cli.phar --path=.local-wp/wordpress eval-file scripts/setup-wordpress.php
```

## 原站产品样例导入

`data/original-products.json` 保存 17 个原站非 3M 产品的来源链接、中英文标题/摘要、Pods 参数、主图和详情图地址。`scripts/import-original-products.php` 会：

- 按 `_wzfmj_original_id` 和语言查找已有产品，重复执行不会创建重复内容。
- 创建或更新 17 对中英文 `product`，关联 Polylang 翻译并分配到对应分类。
- 从原站下载主图和详情图到 WordPress 媒体库，写入来源 URL 和 alt 文本。
- 设置特色图，并保存中英文 Pods 产品参数。
- 在中文详情内容中追加原站中文详情图；英文详情仅使用主图、翻译摘要和文本参数。

执行方式：

```sh
/opt/homebrew/opt/php@8.4/bin/php .local-wp/wp-cli.phar --path=.local-wp/wordpress eval-file scripts/import-original-products.php
```

本机 DNS 将 `www.wzfmj.com` 解析到基准测试网段，WordPress 默认会拒绝该地址。导入脚本只为明确的 `http://www.wzfmj.com/` 来源启用媒体下载白名单，不影响其他外部请求。

当前样例共 34 个产品记录和 65 张唯一媒体库图片（清单含 67 个图片引用，2 个 URL 被不同产品复用）。复核时删除了标注不符且含 3M 标识的 `98455` 产品，并移除了 `127` 的一张 3M 推荐组合详情图；当前样例不含 3M 内容。上传文件位于被忽略的 `.local-wp/wordpress/wp-content/uploads/`，不会提交到 Git；清单和导入脚本可用于在新环境重现。

## SEO 与站点地图

`theme/wzfmj-kadence/inc/seo.php` 负责当前语言页面的搜索与社交元信息：

- 首页、产品、分类、页面和联系页输出描述、Canonical、Open Graph 与 Twitter Card。
- 首页输出 Organization / WebSite 结构化数据，产品页输出 Product 和 BreadcrumbList，分类页输出 BreadcrumbList。
- Canonical 保持在中英文各自页面，不交叉指向另一语言。
- 404 和搜索结果输出 `noindex, follow`。
- WordPress 默认站点地图可通过 `/wp-sitemap.xml` 查看，已移除 users sitemap。
- `robots.txt` 自动加入 `Sitemap: /wp-sitemap.xml`。

快速检查：

```sh
curl -s http://127.0.0.1:8090/ | rg 'description|canonical|og:'
curl -s http://127.0.0.1:8090/en/ | rg 'description|canonical|og:'
curl -s http://127.0.0.1:8090/wp-sitemap.xml
curl -s http://127.0.0.1:8090/robots.txt
```

## 询盘表单与后台

- 联系页 `#inquiry` 区块提供中英文表单，必填姓名为 `name`、邮箱为 `email`、需求为 `message`。
- 产品详情 CTA 使用 `?inquiry_product=<ID>#inquiry` 预填产品；不要改回 `?product=`，该参数会与 WordPress 产品文章类型查询冲突。
- 表单通过 `admin-post.php` 提交，使用 nonce、隐藏蜜罐、最短 2 秒/最长 2 小时提交窗口和 IP 30 秒限流。
- 提交成功后保存为私有 `inquiry` 内容，后台菜单“询盘”可查看姓名、公司、邮箱、电话/微信、产品、语言和留言。
- 通知邮箱暂不需要配置，默认使用网站公开邮箱 `272386649@qq.com`。“询盘 > 询盘设置”保留为可选覆盖项，保存为 `wzfmj_inquiry_email`；留空时使用默认公开邮箱。
- 代码会调用 `wp_mail()` 并把返回值写入 `_wzfmj_inquiry_mail_sent`。`1` 只表示邮件已交给服务器邮件系统，不代表已确认送达；当前以后台“询盘”记录为准，后续如需邮件通知再验证服务器投递。
- 提交结果通过 `?inquiry=success|error&reason=...#inquiry` 回显，英文表单会回到英文联系页。

查看本机询盘并清理测试记录：

```sh
/opt/homebrew/opt/php@8.4/bin/php .local-wp/wp-cli.phar --path=.local-wp/wordpress post list --post_type=inquiry --post_status=any --fields=ID,post_title,post_status
/opt/homebrew/opt/php@8.4/bin/php .local-wp/wp-cli.phar --path=.local-wp/wordpress post delete <ID> --force
```

## 数据库与安全边界

- WordPress 当前连接 Homebrew MariaDB，库名为 `wzfmj_local`。本机应用数据库账户凭据保存在被忽略的 `.local-wp/mariadb-credentials.txt`。
- 迁移前的 SQLite 文件仍保存在 `.local-wp/wzfmj.sqlite`，WordPress web 根目录之外。迁移时创建的 SQLite 数据库、配置和 drop-in 备份也留在 `.local-wp/`。
- SQLite Database Integration 插件保留在本机但处于停用状态，便于对照迁移前环境。
- `.local-wp/` 已加入 `.gitignore`。确认敏感信息不会被提交后再提交代码。
- 这是开发和后台体验验证环境。PHP 内置服务器仅用于本机开发。
- 正式服务器数据库应使用服务器实际支持并经验证的 MySQL 或 MariaDB 配置。

## 公网测试部署

2026-12-13 已将当前站点部署到阿里云上海轻量应用服务器，用于公网验收。

- 实例：`WordPress-dfwh`，地域 `cn-shanghai`，规格 `2C1G`；公网 IP `47.117.57.176`，私网 IP `172.24.60.9`。
- 系统与服务：Alibaba Cloud Linux 3，Nginx 1.26.3，PHP 8.3.25，MariaDB 10.5.27，WordPress 7.2。
- 站点目录：`/www/wwwroot/wordpress`；站点维护文件和导入脚本位于 `/www/wwwroot/wzfmj-site`。
- 启用主题：Kadence 1.6.0.2 父主题和 `wzfmj-kadence` 0.1.0 子主题。
- 启用插件：Polylang 3.9.3、Pods 3.3.9.2。本地导入的 17 个产品、中文/英文页面、分类、菜单和 SEO 配置均已迁移。
- 数据库从本机导出后导入，并将 `http://127.0.0.1:8090` 替换为 `http://47.117.57.176`。
- 已创建 1G Swap `/swapfile`；PHP-FPM 的 `pm.max_children` 已从默认 50 收紧到 5，适配 1G 内存。
- 部署前备份位于 `/www/backup/wzfmj-predeploy-20261213-101439/`，包含 `wordpress-files.tar.gz` 和 `wordpress.sql`，仅保存在服务器上。
- 后台可使用迁移后的本机测试管理员账号登录；后台、询盘、产品页和站点地图均已验证。
- 当前测试站使用 IP 和 HTTP，尚未配置正式域名、HTTPS 和域名切换。正式上线时需更新 `home`、`siteurl`，替换 IP，配置 Nginx 域名和证书，并重新生成伪静态。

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
- Pods 产品类型使用独立数据表，当前字段为型号、磨料、背基、粒度范围、尺寸 / 规格、适用工件材料、工序与应用、包装规格、产品亮点、应用说明、注意事项和技术资料链接。
- 已临时创建一对中英文草稿，验证语言指定、翻译关联反查和 `model` 字段保存读取。测试产品已永久删除。
- Playwright 桌面端检查确认产品后台列表显示中文、英文筛选状态；新增产品表单显示语言选择和英文翻译入口，Pods 字段可在表单中编辑。
- 后台字段标签已改为中文，编辑界面使用经典编辑器。
- `/` 与 `/en/` 均返回 HTTP 200，语言属性分别为 `zh-CN` 和 `en-US`，并分别显示中英文正式首页。
- 管理后台未登录时会跳转至登录页。
- 已用 Playwright 检查桌面和移动端首页、产品列表、产品详情、分类归档、语言切换和移动导航。产品详情模板使用临时测试产品验证后已删除。
- 中英文首页、产品、分类、联系页的描述、Canonical、Open Graph 和 JSON-LD 已检查；404/搜索页 noindex、站点地图和 robots.txt 已检查。
- 询盘表单已验证必填、邮箱格式、错误 nonce、蜜罐、30 秒限流、中英文回跳、产品预填和后台字段保存；桌面与移动端表单无横向溢出。

仍需据业务确认产品字段的最终必填规则、分类层级、产品批量导入和图片/技术资料维护流程；当前样例已导入，完整正式产品资料仍待确认。

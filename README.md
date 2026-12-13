# 五子方双语网站原型

本项目是五子方新网站的可运行首页原型，支持中文与英文切换、产品分类筛选和移动端布局。产品目录保存在 `data/products.json`，可直接维护中英文名称、介绍、分类和展示规格。

页头和页脚使用原网站提供的透明背景品牌 Logo，文件位于 `assets/`。

## 本机预览

需要 Node.js 18 或更高版本。

```sh
npm start
```

然后打开 <http://127.0.0.1:4173>。

## 更新产品

编辑 `data/products.json`。为产品增加一条记录，填写稳定且唯一的 `id`、产品 `category`、中英文字段和展示用 `visual`。可用的分类为 `belts`、`discs`、`flap` 和 `nonwoven`。保存后刷新页面即可查看。

当前版本为内容原型，使用独立 JSON 目录以便快速试用产品字段和中英双语内容。正式网站的方向是评估 WordPress 和成熟主题/插件，再把确认后的产品字段配置到后台维护。当前原型还没有 WordPress 后台。

## WordPress 本机站点

WordPress 主题源码位于 `theme/wzfmj-kadence`，是一个以 Kadence 为父主题的子主题。`.local-wp/wordpress/wp-content/themes/wzfmj-kadence` 通过符号链接指向该目录，修改主题源码后刷新页面即可生效。

主题包含双语首页、产品列表、产品详情、产品分类归档、关于、应用、联系和 404 模板。界面文案按当前 Polylang 语言输出，产品分类、页面和语言切换由 WordPress 后台维护。

主题还包含双语 SEO 元信息、Canonical、Open Graph、产品/面包屑结构化数据、WordPress 站点地图和 robots.txt。联系页提供中英文询盘表单，产品详情按钮会预填当前产品；提交记录保存在后台“询盘”菜单。

初始化或重新同步本机站点数据：

```sh
/opt/homebrew/opt/php@8.4/bin/php .local-wp/wp-cli.phar --path=.local-wp/wordpress eval-file scripts/setup-wordpress.php
```

该脚本可重复执行，用于创建中英文产品分类、页面、翻译关联、首页设置，并把产品字段标签配置为中文。

本机 WordPress 地址为 <http://127.0.0.1:8090/>，英文首页为 <http://127.0.0.1:8090/en/>。启动方式和后台账号位置见 [LOCAL_WORDPRESS.md](LOCAL_WORDPRESS.md)。

公网测试站已部署到阿里云上海轻量应用服务器，当前可通过 <http://47.117.57.176/> 访问，英文首页为 <http://47.117.57.176/en/>。测试环境、备份路径和验证结果见 [LOCAL_WORDPRESS.md](LOCAL_WORDPRESS.md)。

询盘通知默认使用网站公开邮箱 `272386649@qq.com`，暂不需要额外配置。后台“询盘”列表始终保存完整提交记录；如后续需要更换通知地址，可在“询盘 > 询盘设置”填写备用邮箱。

旧站链接不设置 301 或跳转映射；新站验收后直接将域名指向新服务器。

## 项目计划

完整目标、实施阶段、当前进度和待办事项记录在 [PROJECT_PLAN.md](PROJECT_PLAN.md)。完成阶段或关键决策后同步更新该文件。

原站各栏目结构、产品分类和待公司确认的信息记录在 [CONTENT_AUDIT.md](CONTENT_AUDIT.md)。

原站产品列表抽查和详情字段建议记录在 [PRODUCT_INVENTORY.md](PRODUCT_INVENTORY.md)。

本机 WordPress 环境、启动方式和组件版本记录在 [LOCAL_WORDPRESS.md](LOCAL_WORDPRESS.md)。

## GitHub

项目使用 Git 管理，GitHub 仓库为 `https://github.com/TwoFace2014/wzfmj-site`。当前分支为 `main`，提交前先在本机验证：

```sh
git status
git add README.md PROJECT_PLAN.md
git commit -m "Update project plan"
git push
```

不要提交服务器凭据、数据库密码或客户联系数据。

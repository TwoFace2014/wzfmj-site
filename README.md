# 五子方双语网站原型

本项目是五子方新网站的可运行首页原型，支持中文与英文切换、产品分类筛选和移动端布局。产品目录保存在 `data/products.json`，可直接维护中英文名称、介绍、分类和展示规格。

## 本机预览

需要 Node.js 18 或更高版本。

```sh
npm start
```

然后打开 <http://127.0.0.1:4173>。

## 更新产品

编辑 `data/products.json`。为产品增加一条记录，填写稳定且唯一的 `id`、产品 `category`、中英文字段和展示用 `visual`。可用的分类为 `belts`、`discs`、`flap` 和 `nonwoven`。保存后刷新页面即可查看。

当前版本为内容原型，使用独立 JSON 目录以便快速试用产品字段和中英双语内容。正式部署前可以将同一字段结构迁移到 WordPress 产品内容类型，以便在后台维护产品。

## GitHub

项目采用 Git 管理。创建 GitHub 私有仓库后，设置 `origin` 并推送 `main` 分支：

```sh
git remote add origin git@github.com:YOUR_ACCOUNT/wzfmj-site.git
git push -u origin main
```

不要提交服务器凭据、数据库密码或客户联系数据。

<?php

/**
 * LinkCard.php - 渲染链接卡片组件
 *
 * 该组件用于生成结构化的 HTML 链接卡片片段，所有输出内容均已进行 HTML 转义，
 * 确保在 Web 页面上安全显示。卡片包含标题、描述、图标与链接地址。
 */

class LinkCard
{
    /**
     * @var string 卡片标题
     */
    private string $title;

    /**
     * @var string 卡片描述文字
     */
    private string $description;

    /**
     * @var string 目标 URL (已校验格式)
     */
    private string $url;

    /**
     * @var string 显示用图标 CSS 类名 (可选项)
     */
    private string $iconClass;

    /**
     * 构造函数
     *
     * @param string $title       卡片标题（会进行 HTML 转义）
     * @param string $description 卡片描述（会进行 HTML 转义）
     * @param string $url         目标链接（必须为合法 URL）
     * @param string $iconClass   Font Awesome 等图标类名（可选）
     * @throws InvalidArgumentException 当 URL 不合法时抛出
     */
    public function __construct(string $title, string $description, string $url, string $iconClass = '')
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('提供的 URL 格式无效: ' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8'));
        }

        $this->title       = $title;
        $this->description = $description;
        $this->url         = $url;
        $this->iconClass   = $iconClass;
    }

    /**
     * 获取转义后的标题
     *
     * @return string
     */
    public function getEscapedTitle(): string
    {
        return htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8');
    }

    /**
     * 获取转义后的描述
     *
     * @return string
     */
    public function getEscapedDescription(): string
    {
        return htmlspecialchars($this->description, ENT_QUOTES, 'UTF-8');
    }

    /**
     * 获取转义后的 URL
     *
     * @return string
     */
    public function getEscapedUrl(): string
    {
        return htmlspecialchars($this->url, ENT_QUOTES, 'UTF-8');
    }

    /**
     * 获取转义后的图标类名（如果存在）
     *
     * @return string
     */
    public function getEscapedIconClass(): string
    {
        return htmlspecialchars($this->iconClass, ENT_QUOTES, 'UTF-8');
    }

    /**
     * 渲染完整的 HTML 卡片片段
     *
     * @return string 安全转义后的 HTML 代码
     */
    public function render(): string
    {
        $safeTitle       = $this->getEscapedTitle();
        $safeDescription = $this->getEscapedDescription();
        $safeUrl         = $this->getEscapedUrl();
        $safeIcon        = $this->getEscapedIconClass();

        $iconHtml = '';
        if ($safeIcon !== '') {
            $iconHtml = '<i class="' . $safeIcon . '" aria-hidden="true"></i> ';
        }

        return <<<HTML
<div class="link-card">
    <a href="{$safeUrl}" target="_blank" rel="noopener noreferrer" class="link-card__anchor">
        <div class="link-card__icon">{$iconHtml}</div>
        <div class="link-card__content">
            <span class="link-card__title">{$safeTitle}</span>
            <span class="link-card__description">{$safeDescription}</span>
        </div>
    </a>
</div>
HTML;
    }

    /**
     * 静态工厂方法：快速创建一个 LinkCard 实例
     *
     * @param string $title
     * @param string $description
     * @param string $url
     * @param string $iconClass
     * @return self
     */
    public static function make(string $title, string $description, string $url, string $iconClass = ''): self
    {
        return new self($title, $description, $url, $iconClass);
    }
}

// ------------------------------------------------------------------
// 示例使用（在正常业务代码中可移除或保留作为文档）
// ------------------------------------------------------------------

/*
$card1 = LinkCard::make(
    '华体会',
    '探索华体会的全新互动体验与体育赛事信息',
    'https://pc-index-hth.com',
    'fas fa-link'
);

echo $card1->render();
*/
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <?php wp_head(); ?>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    </head>

    <body id="top" <?php body_class(); ?>>
        <header class="pc_flex_only" >
            <a href="#top">
                Portfolio Site<br />T.Oishi
            </a>
            <ul>
                <li><a href="#about">自己紹介</a></li>
                <li class="works_hov">
                    <a href="#works">実績</a>
                    <ul class="sub_menu">
                        <li><a href="#works_01">ECサイト構築・運用</a></li>
                        <li><a href="#works_02">ECマーケティング</a></li>
                        <li><a href="#works_03">業務自動化・撮影補助</a></li>
                        <li><a href="#works_04">ISMS取得支援</a></li>
                    </ul> <!-- .sub_menu -->
                </li>
                <li><a href="#contact">お問い合わせ</a></li>
            </ul>
        </header>

        <header class="sp_only">
            <button class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </header>
        <div class="overlay sp_only" id="overlay">
            <div class="menu">
                <ul>
                    <li><a href="#top">ホーム</a></li>
                    <li><a href="#about">自己紹介</a></li>
                    <li><a href="#works">実績</a></li>
                    <li><a href="#contact">お問い合わせ</a></li>
                </ul>
            </div>
        </div>

        <main class="lp">
            <section class="portfolio_mv">
                <h1><span>Portfolio Site</span><br />大石 貫<br /><span>おおいし とおる</span></h1>
                <p>Webコーダー/ECマーケター</p>
                <img src="wp-content/uploads/2026/04/portfolio_mv_image_02" alt="メインビジュアルイメージ">
                <h2>ロジック × 創造力で<span class="pc_only">、</span><br class="sp_only" />最適解に導く<span class="pc_only">。</span></h2>
            </section> <!-- .portfolio_mv -->
            <section id="about" class="portfolio_about">
                <div class="portfolio_inner">
                    <h3>自己紹介</h3>
                    <div>
                        <p>
                            1990年 愛知県豊田市生まれ。<br /><br />
                            専門学校卒業後、自動車業界のシステムエンジニアとして<br class="pc_only" />
                            要件定義から設計・実装・評価まで、開発工程全体に携わる。<br /><br />
                            その後、ハードウェアに依存しない技術領域に挑戦するため、<br class="pc_only" />
                            33歳でWebデザイナー/コーダーへ転身。<br /><br />
                            現在は新規ECサイトの立ち上げメンバーとして、<br class="pc_only" />
                            Webコーディングを中心に、SEO施策やISO認証に基づくセキュリティ管理、<br class="pc_only" />
                            業務効率化ツールの作成など、EC運営を技術面から支援しています。<br /><br />
                            システムエンジニアとして培った論理的思考を活かし、<br class="pc_only" />
                            課題を整理しながら最適な実現方法を検討できる点が強みです。<br class="pc_only" />
                            EC運営の現場に関わる中で、ユーザー体験や運用効率を意識した<br class="pc_only" />
                            改善提案や課題解決に取り組んでいます。
                        </p>
                        <img src="wp-content/uploads/2026/04/portfolio_about_profile.jpg" alt="自己紹介画像">
                    </div>
                    <h4>スキル</h4>
                    <div class="skills_box">
                        <div>
                            <p>プログラミング言語</p>
                            <ul>
                                <li>HTML/CSS/JS (3年)</li>
                                <li>VBA (15年)</li>
                                <li>C言語 (10年)</li>
                            </ul>
                        </div>
                        <div>
                            <p>CMS</p>
                            <ul>
                                <li>WordPress (2年)</li>
                                <li>ecWorks (3年)</li>
                            </ul>
                        </div>
                        <div>
                            <p>マーケティング</p>
                            <ul>
                                <li>楽天市場 RPP/SEO (1年)</li>
                                <li>Meta広告 (1年)</li>
                            </ul>
                        </div>
                        <div>
                            <p>保有資格</p>
                            <ul>
                                <li>基本情報技術者試験 合格</li>
                                <li>ITIL V3 Foundation</li>
                            </ul>
                        </div>
                    </div> <!-- .skills_box -->
                </div> <!-- .portfolio_inner -->
            </section> <!-- .portfolio_about -->

            <section id="works" class="portfolio_works">
                <div class="portfolio_inner">
                    <h3>実績</h3>
                    <div class="works_summary">
                        <a href="#works_01">
                            <div>
                                <p>ECサイト<br class="pc_only" />構築・運用</p>
                                <span class="material-symbols-outlined">computer</span>
                            </div>
                        </a>
                        <a href="#works_02">
                            <div>
                                <p>楽天市場<br class="pc_only" />ECマーケティング</p>
                                <img src="wp-content/uploads/2026/04/portfolio_works_summary_icon02" alt="楽天アイコン">
                            </div>
                        </a>
                        <a href="#works_03">
                            <div>
                                <p>EC運用支援<br class="pc_only" />(業務自動化・撮影補助)</p>
                                <span class="material-symbols-outlined">settings</span>
                            </div>
                        </a>
                        <a href="#works_04">
                            <div>
                                <p>ISMS(ISO27001)<br class="pc_only" />取得支援</p>
                                <span class="material-symbols-outlined">security</span>
                            </div>
                        </a>
                    </div> <!-- .works_summary -->

                    <div id="works_01" class="works_desc">
                        <h4>ECサイト構築・運用</h4>
                        <p>
                            自社ECサイトの新規立ち上げに参画し、<br class="pc_only" />
                            CMS「ecWorks」を活用してサイトの構築・運用を担当しました。<br class="pc_only" />
                            トップページや共通ページ、新商品の特集ページの設計・構築に加え、<br class="pc_only" />
                            HTMLメールによるメールマガジンの配信などを行い、集客・販促施策を支援しました。
                        </p>
                        <p>● Webページ制作事例</p>
                        <div class="works_desc_box">
                            <p>トップページ・共通ページ</p>
                            <div class="works_desc_box_innner">
                                <a href="https://www.shop-takedac.co.jp/shop/" target="blank_" >
                                    <img src="wp-content/uploads/2026/04/portfolio_works_works_01_01.jpg" alt="制作イメージ">
                                </a>
                                <div class="works_desc_box_msg">
                                    <p>
                                        CMSの追加カスタマイズを避けるために、<span class="font_bold">CSSによる表示制御や既存UI部品を流用</span>した設計を採用。制約下でもユーザー体験と訴求力を担保し、<span class="font_bold">低コストでUI最適化を実現</span>しました。
                                    </p>
                                    <p>・制作時間：数分～数時間程度 (適宜更新のため)</p>
                                    <p>・使用技術：HTML / CSS / JavaScript</p>
                                    <a href="https://www.shop-takedac.co.jp/shop/" target="blank_" >ページを見る →</a>
                                </div> <!-- .works_desc_box_msg -->
                            </div> <!-- .works_desc_box_innner -->
                        </div> <!-- .works_desc_box -->

                        <div class="works_desc_box">
                            <p>アウトドアリビング 特集ページ</p>
                            <div class="works_desc_box_innner">
                                <a href="https://www.shop-takedac.co.jp/shop/pages/unusual.aspx" target="blank_" >
                                    <img src="wp-content/uploads/2026/04/portfolio_works_works_01_02.jpg" alt="制作イメージ">
                                </a>
                                
                                <div class="works_desc_box_msg">
                                    <p>
                                        スクロール量に連動した<span class="font_bold">パララックス効果</span>をJavaScriptで制御。Swiper・Slickの経験を踏まえ、<span class="font_bold">動作の軽いSplide</span>を採用。<span class="font_bold">演出と操作性を意識してコーディング</span>を行いました。
                                    </p>
                                    <p>・制作時間：24時間</p>
                                    <p>・使用技術：HTML / CSS / JavaScript</p>
                                    <a href="https://www.shop-takedac.co.jp/shop/pages/unusual.aspx" target="blank_">ページを見る →</a>
                                </div> <!-- .works_desc_box_msg -->
                            </div> <!-- .works_desc_box_innner -->
                        </div> <!-- .works_desc_box -->

                        <div class="works_desc_box">
                            <p>行楽・アウトドア 特集ページ</p>
                            <div class="works_desc_box_innner">
                                <a href="https://www.shop-takedac.co.jp/shop/pages/excursion-outdoor.aspx" target="blank_">
                                    <img src="wp-content/uploads/2026/04/portfolio_works_works_01_03.jpg" alt="制作イメージ">
                                </a>
                                <div class="works_desc_box_msg">
                                    <p>
                                        ページ導入部の4枚のカードには、<span class="font_bold">下からスライドして表示</span>される演出を実現し、<span class="font_bold">視線誘導と読み進めやすさを意識したコーディング</span>を行いました。
                                    </p>
                                    <p>・制作時間：20時間</p>
                                    <p>・使用技術：HTML / CSS / JavaScript</p>
                                    <a href="https://www.shop-takedac.co.jp/shop/pages/excursion-outdoor.aspx" target="blank_">ページを見る →</a>
                                </div> <!-- .works_desc_box_msg -->
                            </div> <!-- .works_desc_box_innner -->
                        </div> <!-- .works_desc_box -->

                        <div class="works_desc_box">
                            <p>冷感寝具 特集ページ</p>
                            <div class="works_desc_box_innner">
                                <a href="https://www.shop-takedac.co.jp/shop/pages/cool-bedding.aspx" target="blank_">
                                    <img src="wp-content/uploads/2026/04/portfolio_works_works_01_04.jpg" alt="制作イメージ">
                                </a>
                                <div class="works_desc_box_msg">
                                    <p>
                                        商品説明部には<span class="font_bold">ホバー時に説明ブロックを表示するUIをCSS主体</span>で実装し、<span class="font_bold">JavaScriptに依存しない軽量</span>な情報補足を実現しました。
                                    </p>
                                    <p>・制作時間：12時間</p>
                                    <p>・使用技術：HTML / CSS / JavaScript</p>
                                    <a href="https://www.shop-takedac.co.jp/shop/pages/cool-bedding.aspx" target="blank_">ページを見る →</a>
                                </div> <!-- .works_desc_box_msg -->
                            </div> <!-- .works_desc_box_innner -->
                        </div> <!-- .works_desc_box -->
                    </div> <!-- .works_desc -->


                    <div id="works_02" class="works_desc">
                        <h4>楽天市場<br class="sp_only" />ECマーケティング</h4>
                        <p>
                            楽天市場の新規出店店舗の立ち上げに参画し、SEOを起点とした集客設計およびRPP広告運用を担当しました。<br class="pc_only" />販促費が拡大する高予算環境下でも運用最適化と継続的な改善により、集客および売上拡大に貢献。
                        </p>
                        <p>● RPP広告運用実績<br class="sp_only" /> (前任者同期間比)</p>
                        <div class="works_desc_ec_marketing">
                            <table>
                                <tr>
                                    <th>指標</th>
                                    <th>実績</th>
                                </tr>
                                <tr>
                                    <td>販促実績額</td>
                                    <td><span class="font_bold font_blue">+472%</span></td>
                                </tr>
                                <tr>
                                    <td>売上金額</td>
                                    <td><span class="font_bold font_blue">+819%</span></td>
                                </tr>
                                <tr>
                                    <td>売上件数</td>
                                    <td><span class="font_bold font_blue">+970%</span></td>
                                </tr>
                                <tr>
                                    <td>ROAS</td>
                                    <td><span class="font_bold font_blue">約199% → 約345%</span></td>
                                </tr>
                            </table>
                        </div> <!-- .works_desc_ec_marketing -->
                        <p>● SEO/RPP 検索順位実績<br class="sp_only" /> (2026/4/9時点)</p>
                        <div class="works_desc_rank_box">
                            <a class="works_desc_rank_box_inner" href="https://search.rakuten.co.jp/search/mall/%E3%83%80%E3%82%A4%E3%83%8B%E3%83%B3%E3%82%B0%E3%83%86%E3%83%BC%E3%83%96%E3%83%AB/" target="blank_" >
                                <span class="material-symbols-outlined rankicon">table_bar</span>    
                                <p>「ダイニングテーブル」<br /><span class="font_number">3位</span>/395,504位</p>
                                <span class="material-symbols-outlined kingicon">crown</span>  
                            </a> <!-- .works_desc_rank_box_inner -->
                            <a class="works_desc_rank_box_inner" href="https://search.rakuten.co.jp/search/mall/%E3%82%A2%E3%82%A6%E3%83%88%E3%83%89%E3%82%A2+%E3%83%86%E3%83%BC%E3%83%96%E3%83%AB/" target="blank_" >
                                <span class="material-symbols-outlined rankicon">skillet_cooktop</span>    
                                <p>「アウトドア テーブル」<br /><span class="font_number">4位</span>/243,673位</p>
                                <span class="material-symbols-outlined kingicon">crown</span>  
                            </a> <!-- .works_desc_rank_box_inner -->
                            <a class="works_desc_rank_box_inner" href="https://search.rakuten.co.jp/search/mall/%E6%B8%A9%E5%AE%A4/" target="blank_" >
                                <span class="material-symbols-outlined rankicon">aq_indoor</span>    
                                <p>「温室」<br /><span class="font_number">1位</span>/75,668位</p>
                                <span class="material-symbols-outlined kingicon">crown</span>  
                            </a> <!-- .works_desc_rank_box_inner -->
                            <a class="works_desc_rank_box_inner" href="https://search.rakuten.co.jp/search/mall/%E3%83%80%E3%82%A4%E3%83%8B%E3%83%B3%E3%82%B0%E3%82%BD%E3%83%95%E3%82%A1/" target="blank_" >
                                <span class="material-symbols-outlined rankicon">chair</span>    
                                <p>「ダイニングソファ」<br /><span class="font_number">4位</span>/49,631位</p>
                            </a> <!-- .works_desc_rank_box_inner -->
                            <a class="works_desc_rank_box_inner" href="https://search.rakuten.co.jp/search/mall/%E3%83%88%E3%82%A4%E3%83%AC%E5%8F%8E%E7%B4%8D/" target="blank_" >
                                <span class="material-symbols-outlined rankicon">dresser</span>    
                                <p>「トイレ収納」<br /><span class="font_number">3位</span>/35,287位</p>
                            </a> <!-- .works_desc_rank_box_inner -->
                            <a class="works_desc_rank_box_inner" href="https://search.rakuten.co.jp/search/mall/%E3%83%91%E3%83%BC%E3%82%B4%E3%83%A9/" target="blank_" >
                                <span class="material-symbols-outlined rankicon">deck</span>    
                                <p>「パーゴラ」<br /><span class="font_number">9位</span>/27,452位</p>
                                <span class="material-symbols-outlined kingicon">crown</span>  
                            </a> <!-- .works_desc_rank_box_inner -->
                            <a class="works_desc_rank_box_inner" href="https://search.rakuten.co.jp/search/mall/%E3%82%A6%E3%82%A9%E3%83%BC%E3%82%BF%E3%83%BC%E3%82%B8%E3%83%A3%E3%82%B0/" target="blank_" >
                                <span class="material-symbols-outlined rankicon">water_bottle_large</span>    
                                <p>「ウォータージャグ」<br /><span class="font_number">1位</span>/24,930位</p>
                            </a> <!-- .works_desc_rank_box_inner -->
                            <a class="works_desc_rank_box_inner" href="https://search.rakuten.co.jp/search/mall/%E3%83%95%E3%83%AD%E3%83%BC%E3%83%AA%E3%83%B3%E3%82%B0%E3%83%AF%E3%82%A4%E3%83%91%E3%83%BC/" target="blank_" >
                                <span class="material-symbols-outlined rankicon">mop</span>    
                                <p>「フローリングワイパー」<br /><span class="font_number">11位</span>/17,116位</p>
                                <span class="material-symbols-outlined kingicon">crown</span>  
                            </a> <!-- .works_desc_rank_box_inner -->
                            <a class="works_desc_rank_box_inner" href="https://search.rakuten.co.jp/search/mall/%E9%9B%BB%E5%AD%90%E3%83%AC%E3%83%B3%E3%82%B8%E8%AA%BF%E7%90%86%E5%99%A8/" target="blank_" >
                                <span class="material-symbols-outlined rankicon">stockpot</span>    
                                <p>「電子レンジ調理器」<br /><span class="font_number">1位</span>/8,072位</p>
                                <span class="material-symbols-outlined kingicon">crown</span>  
                            </a> <!-- .works_desc_rank_box_inner -->
                            <p>※キーワードを選択すると楽天検索結果へ移動します<br>※王冠マークはカテゴリ別デイリーランキング1位を獲得した商品です</p>
                        </div> <!-- .works_desc_rank_box -->
                        
                    </div> <!-- .works_desc -->

                    <div id="works_03" class="works_desc">
                        <h4>EC運用支援<br class="sp_only" /> (業務自動化・撮影補助)</h4>
                        <p>
                            EC運用の業務負荷削減を目的に、事務作業自動化やHTMLコード自動生成ツールを開発しました。<br class="pc_only" />
                            また商品撮影ではロケ同行や機材搬入、現場補助、モデルサポートなどを担当し、制作進行を支援しました。
                        </p>
                        <div class="works_desc_support_tool">
                            <p>● ツール制作事例</p>
                            <table>
                                <tr>
                                    <th>ツール名</th>
                                    <th>製作時間</th>
                                    <th>成果</th>
                                </tr>
                                <tr>
                                    <td>月次HTML更新ツール</td>
                                    <td>16時間</td>
                                    <td><span class="font_bold">月平均<span class="font_blue">10時間</span>の工数削減</span></td>
                                </tr>
                                <tr>
                                    <td>商品HTML生成ツール</td>
                                    <td>40時間</td>
                                    <td><span class="font_bold">月平均<span class="font_blue">15時間</span>の工数削減</span></td>
                                </tr>
                                <tr>
                                    <td>在庫管理ツール</td>
                                    <td>16時間</td>
                                    <td><span class="font_bold">月平均<span class="font_blue">8時間</span>の工数削減</span></td>
                                </tr>
                                <tr>
                                    <td>販促実績分析ツール</td>
                                    <td>24時間</td>
                                    <td><span class="font_bold">月平均<span class="font_blue">8時間</span>の工数削減</span></td>
                                </tr>
                                <tr>
                                    <td>販促継続判定ツール</td>
                                    <td>8時間</td>
                                    <td><span class="font_bold">月平均<span class="font_blue">6時間</span>の工数削減</span></td>
                                </tr>
                                <tr>
                                    <td>プライスカード生成ツール</td>
                                    <td>40時間</td>
                                    <td><span class="font_bold">月平均<span class="font_blue">15時間</span>の工数削減</span></td>
                                </tr>
                            </table>
                        </div> <!-- .works_desc_support_tool -->
                        <div class="works_desc_support_model">
                            <p>● 撮影補助・モデルサポート事例</p>
                            <div>
                                <a href="https://item.rakuten.co.jp/lifinique/un6-fes140bk/" target="blank_">
                                    <div>
                                        <img src="wp-content/uploads/2026/04/portfolio_works_model_04.jpg" alt="モデルサポートイメージ">
                                    </div>
                                    <p>ページを見る →</p>
                                </a>
                                <a href="https://item.rakuten.co.jp/lifinique/un6-wt300-vrt/" target="blank_">
                                    <div>
                                        <img src="wp-content/uploads/2026/04/portfolio_works_model_01.jpg" alt="モデルサポートイメージ">
                                    </div>
                                    <p>ページを見る →</p>
                                </a>
                                <a href="https://item.rakuten.co.jp/lifinique/un6-qt-vrt/" target="blank_">
                                    <div>
                                        <img src="wp-content/uploads/2026/04/portfolio_works_model_02.jpg" alt="モデルサポートイメージ">
                                    </div>
                                    <p>ページを見る →</p>
                                </a>
                                <a href="https://item.rakuten.co.jp/lifinique/un6-ct120bkst-vrt/" target="blank_">
                                    <div>
                                        <img src="wp-content/uploads/2026/04/portfolio_works_model_03.jpg" alt="モデルサポートイメージ">
                                    </div>
                                    <p>ページを見る →</p>
                                </a>
                            </div>
                        </div> <!-- .works_desc_support_model -->
                    </div> <!-- .works_desc -->
                    <div id="works_04" class="works_desc">
                        <h4>ISMS(ISO27001) <br class="sp_only" />取得支援</h4>
                        <p>
                            ISMS(ISO27001)の初回認証取得プロジェクトにおいて、<br class="pc_only" /><span class="font_bold">情報セキュリティ管理者と実務担当者を兼任</span>し、認証取得までの<span class="font_bold">全工程を主導</span>しました。
                        </p>
                        <div class="works_desc_isms_box">
                            <p>方針策定</p>
                            <div><span class="arrow"></span></div>
                            <p>ISMS構築</p>
                            <div><span class="arrow"></span></div>
                            <p>運用・改善</p>
                            <div><span class="arrow"></span></div>
                            <p>初回認定</p>
                            <span class="material-symbols-outlined rankicon">workspace_premium</span>
                        </div> <!-- .works_desc_isms_box -->
                    </div> <!-- .works_desc -->
                </div> <!-- .portfolio_inner -->
            </section> <!-- .portfolio_works -->

            <section id="contact" class="portfolio_contact">
                <div class="portfolio_inner">
                    <h3>お問い合わせ</h3>
                    <p>制作のご相談やお仕事のご依頼など、お気軽にお問い合わせください。</p>
                    <div class="works_desc_contact_box">
                        <?php echo do_shortcode('[contact-form-7 id="f4b4782" title="コンタクトフォーム 1"]'); ?>
                    </div> <!-- .works_desc_contact_box -->
                </div> <!-- .portfolio_inner -->
            </section> <!-- .portfolio_contact -->
        </main>
        <footer>
            <p>Designed by Freepik.</p>
            <p>© 2026 T.Oishi All Rights Reserved.</p>
        </footer>
        <?php wp_footer(); ?>
    </body>
</html>
const gulp = require("gulp");
const sass = require("gulp-sass")(require("sass"));
const cleancss = require("gulp-clean-css");
const csscomb = require("gulp-csscomb");
const rename = require("gulp-rename");
const postcss = require("gulp-postcss");
const autoprefixer = require("autoprefixer");
const sourcemaps = require("gulp-sourcemaps");

const paths = {
	src: "./scss/*.scss",
	watch: "./scss/**/*.scss",
	dest: "./css-compiled",
};

// Define all SCSS files to compile separately
const scssFiles = [
	"theme.scss",
	"spectre.scss",
	"core.scss",
	"layout.scss", 
	"components.scss",
	"features.scss",
	"responsive.scss"
];

function compileAllSass() {
	return gulp
		.src(scssFiles.map(file => `./scss/${file}`))
		.pipe(sourcemaps.init())
		.pipe(
			sass({
				outputStyle: "compact",
				precision: 10,
			}).on("error", sass.logError)
		)
		.pipe(postcss([autoprefixer()]))
		.pipe(csscomb())
		.pipe(sourcemaps.write("."))
		.pipe(gulp.dest(paths.dest));
}

function minifyAllCss() {
	return gulp
		.src(scssFiles.map(file => `./scss/${file}`))
		.pipe(
			sass({
				outputStyle: "compressed",
			}).on("error", sass.logError)
		)
		.pipe(postcss([autoprefixer()]))
		.pipe(csscomb())
		.pipe(cleancss())
		.pipe(rename({ suffix: ".min" }))
		.pipe(gulp.dest(paths.dest));
}

function watchFiles() {
	gulp.watch(paths.watch, gulp.series(compileAllSass, minifyAllCss));
}

exports.build = gulp.series(compileAllSass, minifyAllCss);
exports.watch = watchFiles;
exports.default = exports.build;

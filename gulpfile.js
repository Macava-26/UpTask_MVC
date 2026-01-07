// Importaciones principales
import { src, dest, watch, series } from 'gulp';
import * as dartSass from 'sass';
import gulpSass from 'gulp-sass';
import terser from 'gulp-terser';
import plumber from 'gulp-plumber';

const sass = gulpSass(dartSass);

// Rutas de archivos
const paths = {
    scss: 'src/scss/**/*.scss',
    js: 'src/js/**/*.js'
};

// Tarea CSS con plumber integrado
export function css(done) {
    src(paths.scss, { sourcemaps: true })
        .pipe(plumber({ // evita que gulp se detenga por errores de sintaxis
            errorHandler: function(err) {
                console.error(err.message);
                this.emit('end'); // continúa el proceso
            }
        }))
        .pipe(sass({
            outputStyle: 'compressed',
            silenceDeprecations: ['legacy-js-api']
        }).on('error', sass.logError))
        .pipe(dest('./public/build/css', { sourcemaps: '.' }));
    done();
}

// Tarea JS
export function js(done) {
    src(paths.js)
        .pipe(terser())
        .pipe(dest('./public/build/js'));
    done();
}

// Tarea de desarrollo (watcher)
export function dev() {
    watch(paths.scss, css);
    watch(paths.js, js);
}

// Tarea por defecto
export default series(js, css, dev);
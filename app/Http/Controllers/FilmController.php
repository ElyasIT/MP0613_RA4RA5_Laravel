<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array
    {
        $films = Storage::json('/public/films.json');
        return $films;
    }
    /**
     * List films older than input year 
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {
        $old_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Antiguas (Antes de $year)";
        $title2 = "Películas antiguas";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            //foreach ($this->datasource as $film) {
            if ($film['year'] < $year)
                $old_films[] = $film;
        }
        return view('films.list', ["films" => $old_films, "title" => $title, "title2" => $title2]);
    }
    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Nuevas (Después de $year)";
        $title2 = "Películas nuevas";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year)
                $new_films[] = $film;
        }
        return view('films.list', ["films" => $new_films, "title" => $title, "title2" => $title2]);
    }
    /**
     * Lista TODAS las películas o filtra x año o categoría.
     */
    public function listFilms($year = null, $genre = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis";
        $title2 = "Todas las películas";
        $films = FilmController::readFilms();

        //if year and genre are null
        if (is_null($year) && is_null($genre))
            return view('films.list', ["films" => $films, "title" => $title, "title2" => $title2]);

        //list based on year or genre informed
        foreach ($films as $film) {
            if ((!is_null($year) && is_null($genre)) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x año";
                $films_filtered[] = $film;
            } else if ((is_null($year) && !is_null($genre)) && strtolower($film['genre']) == strtolower($genre)) {
                $title = "Listado de todas las pelis filtrado x categoria";
                $films_filtered[] = $film;
            } else if (!is_null($year) && !is_null($genre) && strtolower($film['genre']) == strtolower($genre) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x categoria y año";
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title, "title2" => $title2]);
    }
    public function filmByYear($year = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis por año";
        $title2 = "Películas por año";
        $films = FilmController::readFilms();

        //if year are null
        if (is_null($year))
            return view('films.list', ["films" => $films, "title" => $title, "title2" => $title2]);

        foreach ($films as $film) {
            if ((!is_null($year)) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado por año " . $year;
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title, "title2" => $title2]);
    }

    public function filmByGenre($genre = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis por genero";
        $title2 = "Películas por género";
        $films = FilmController::readFilms();

        //if genre are null
        if (is_null($genre))
            return view('films.list', ["films" => $films, "title" => $title, "title2" => $title2]);

        foreach ($films as $film) {

            if ((!is_null($genre)) && strtolower($film['genre']) == strtolower($genre)) {
                $title = "Listado de todas las pelis filtrado x categoria";
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title, "title2" => $title2]);
    }
    public function sortFilmsYear()
    {


        $title = "Ordenar las peliculas por orden descendiente";
        $title2 = "Películas ordenadas por año";
        $films = FilmController::readFilms();

        // sort

        $sortFilms = uasort($films, function ($a, $b) {
            return $b["year"] <=> $a["year"];
        });


        return view("films.list", ["films" => $films, "title" => $title, "title2" => $title2]);
    }
    public function countFilms()
    {

        $title = "Contador de todas las pelis";
        $title2 = "Películas";
        $films = FilmController::readFilms();
        $count = count($films);

        return view("films.count", ["counter" => $count, "title" => $title, "title2" => $title2]);
    }

    public function createFilm(Request $request)
    {
        $validator = validator($request->all(), [
            'name' => 'required|string',
            'year' => 'required|integer',
            'genre' => 'required|string',
            'country' => 'required|string',
            'duration' => 'required|integer|min:1',
            'url' => 'required|url',
        ]);

        if ($validator->fails()) {
            return view('welcome', ['error' => $validator->errors()->first()]);
        }

        $name = $request->input('name');
        $year = $request->input('year');
        $genre = $request->get('genre');
        $country = $request->input('country');
        $duration = $request->input('duration');
        $url = $request->input('url');

        if ($this->isFilm($name)) {
            return view('welcome', ['error' => 'Ya existe una película con ese nombre.']);
        }

        $filmJson = [
            'name' => $name,
            'year' => $year,
            'genre' => $genre,
            'country' => $country,
            'duration' => $duration,
            'img_url' => $url,
        ];

        $films = FilmController::readFilms();

        $films[] = $filmJson;

        Storage::disk('public')->put('films.json', json_encode($films, JSON_PRETTY_PRINT));

        return $this->listFilms();
    }

    public function isFilm(string $name): bool
    {

        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ((!is_null($name)) && strtolower($film['name']) == strtolower($name)) {
                return true;
            }
        }

        return false;
    }
}

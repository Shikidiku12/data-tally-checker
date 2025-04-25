import { Box, Button, Checkbox, Grid, Grid2, InputLabel, ListItemText, MenuItem, OutlinedInput, Select, SelectChangeEvent, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, TextField, Typography, useTheme } from '@mui/material';
import axios from 'axios'
import React, { useEffect, useRef, useState } from 'react'
import Paper from '@mui/material/Paper';

const filterColumnOptions = [
  'daily',
  'player',
  'game',
];

const AggregatedGamesMidwayTallyData = () => {
  const [data, setData] = useState([]);
  const [formData, setFormData] = useState({
    game: "",
    player: "",
  });
  const [filterColumn, setFilterColumn] = useState(['daily']);
  const [filterOption, setFilterOption] = useState<string[]>(['daily']);
  const filterOptionRef = useRef<string[]>(['daily']);

  // const filterColumnRef = useRef<string[]>(["daily"]);

  // const handleFilterChange = (event: SelectChangeEvent<typeof filterColumn>) => {
  //   const {
  //     target: { value },
  //   } = event;
  //   setFilterOption(
  //     typeof value === 'string' ? value.split(',') : value,
  //   );
  // };

  const handleFilterChange = (event: SelectChangeEvent<typeof filterOptionRef.current>) => {
    const { target: { value } } = event;
    setFilterOption(typeof value === 'string' ? value.split(',') : value);
    filterOptionRef.current = typeof value === 'string' ? value.split(',') : value;
  };

  const handleFormChange = (event: React.ChangeEvent<HTMLInputElement>) => {
    setFormData({
      ...formData,
      [event.target.name]: event.target.value,
    });
  };

  function init() {
    axios.get(`${import.meta.env.VITE_API_URL}/api/data-tally/midway/aggregated-games`, {
      params: {
        game: formData.game,
        player: formData.player,
        // filterColumn: filterColumn.join(),
        filterColumn: filterOptionRef.current.join()
      }
    })
      .then(response => {
        setData(response.data);
        setFilterColumn(filterOption)
      })
      .catch(error => {
        console.error("Error fetching data:", error);
      });
  }

  const handleSearch = () => {
    init();
  };

  useEffect(() => {
    init();
  }, []);

  console.log(data);

  return (
    <Box sx={{ px: "1rem" }}>
      <Typography sx={{ mb: "1rem", fontWeight: 500, fontSize: "1.2rem" }}>Midway Checker</Typography>
      <Box sx={{ px: "1rem" }}>
        <Grid2 container spacing={2}>
          <Grid item xs={4}>
            <Box>
              <InputLabel >Game</InputLabel>
              <TextField
                id="outlined-basic"
                variant="outlined"
                name="game"
                value={formData.game}
                onChange={handleFormChange} />
            </Box>
          </Grid>
          <Grid item xs={4}>
            <Box>
              <InputLabel >Player</InputLabel>
              <TextField
                id="outlined-basic"
                variant="outlined"
                name="player"
                value={formData.player}
                onChange={handleFormChange} />
            </Box>
          </Grid>
          <Grid item xs={4}>
            <Box>
              <InputLabel id="demo-multiple-checkbox-label">Filter Column</InputLabel>
              <Select
                labelId="demo-multiple-checkbox-label"
                id="demo-multiple-checkbox"
                multiple
                // value={filterOption}
                value={filterOption}
                onChange={handleFilterChange}
                input={<OutlinedInput label="Tag" />}
                renderValue={(selected) => selected.join(', ')}
              >
                {filterColumnOptions.map((filter) => (
                  <MenuItem key={filter} value={filter}>
                    {/* <Checkbox checked={filterOption.includes(filter)} /> */}
                    <Checkbox checked={filterOptionRef.current.includes(filter)} />
                    <ListItemText primary={filter} />
                  </MenuItem>
                ))}
              </Select>
            </Box>
          </Grid>
        </Grid2>
        <Button variant="contained" onClick={handleSearch} sx={{ my: '1rem' }}>Search</Button>
        <TableContainer component={Paper}>
          <Table sx={{ minWidth: 650 }} size="small" aria-label="a dense table">
            <TableHead>
              <TableRow>
                {filterColumn.includes('daily') && <TableCell>Day</TableCell>}
                {filterColumn.includes('player') && <TableCell>Player</TableCell>}
                {filterColumn.includes('game') && <TableCell>Game</TableCell>}
                <TableCell align="right">Currency</TableCell>
                <TableCell align="right">Bet</TableCell>
                <TableCell align="right">Win</TableCell>
                <TableCell align="right">Progressive Bet</TableCell>
                <TableCell align="right">Progressive Win</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {data.map((row, key) => (
                <TableRow
                  key={key}
                  sx={{ '&:last-child td, &:last-child th': { border: 0 } }}
                >
                  {filterColumn.includes('daily') && <TableCell component="th" scope="row">{row.day}</TableCell>}
                  {filterColumn.includes('player') && <TableCell component="th" scope="row">{row.player_name}</TableCell>}
                  {filterColumn.includes('game') && <TableCell component="th" scope="row">{row.ims_game_name}</TableCell>}
                  <TableCell align="right">{row.currency}</TableCell>
                  <TableCell align="right">{row.bet}</TableCell>
                  <TableCell align="right">{row.win}</TableCell>
                  <TableCell align="right">{row.prog_bet}</TableCell>
                  <TableCell align="right">{row.prog_win}</TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      </Box>
    </Box>
  )
}

export default AggregatedGamesMidwayTallyData
import { Box, Button, Checkbox, Grid, Grid2, InputLabel, ListItemText, MenuItem, OutlinedInput, Paper, Select, SelectChangeEvent, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, TextField, Typography, useTheme } from '@mui/material'
import axios from 'axios';
import React, { useEffect, useState } from 'react'

const filterColumnOptions = [
  'daily',
  'player',
  'game',
];

const GamkioskTallyData = () => {
  const [data, setData] = useState([]);
  const [reportBy, setReportBy] = React.useState('daily');
  const [game, setGame] = useState('');
  const [player, setPlayer] = useState('');
  const [filterColumn, setFilterColumn] = useState(['daily']);

  const theme = useTheme();

  const handleFilterChange = (event: SelectChangeEvent<typeof filterColumn>) => {
    const {
      target: { value },
    } = event;
    setFilterColumn(
      // On autofill we get a stringified value.
      typeof value === 'string' ? value.split(',') : value,
    );
  };

  function init() {
    axios.get(`${import.meta.env.VITE_API_URL}/api/game-history/midway`, {
      params: {
        // reportBy: reportBy,
        game: game,
        player: player,
        filterColumn: filterColumn.join(),
      }
    })
      .then(response => {
        setData(response.data);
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
    <Box sx={{ p: "1rem" }}>
      <Typography sx={{ mb: "1rem", fontWeight: 500, fontSize: "1.2rem" }}>Gamzo Checker</Typography>
      <Box sx={{ px: "1rem" }}>
        <Grid2 container spacing={2}>
          <Grid item xs={4}>
            <Box>
              <InputLabel >Game</InputLabel>
              <TextField id="outlined-basic" variant="outlined" />
            </Box>
          </Grid>
          <Grid item xs={4}>
            <Box>
              <InputLabel >Player</InputLabel>
              <TextField id="outlined-basic" variant="outlined" />
            </Box>
          </Grid>
          <Grid item xs={4}>
            <Box>
              <InputLabel id="demo-multiple-checkbox-label">Filter Column</InputLabel>
              <Select
                labelId="demo-multiple-checkbox-label"
                id="demo-multiple-checkbox"
                multiple
                value={filterColumn}
                onChange={handleFilterChange}
                input={<OutlinedInput label="Tag" />}
                renderValue={(selected) => selected.join(', ')}
              >
                {filterColumnOptions.map((filter) => (
                  <MenuItem key={filter} value={filter}>
                    <Checkbox checked={filterColumn.includes(filter)} />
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
                <TableCell>Day</TableCell>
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
                  <TableCell component="th" scope="row">{row.day}</TableCell>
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

export default GamkioskTallyData